<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Services\TicketPrinterService;

class CheckoutController extends Controller
{
    protected $ticketPrinter;

    public function __construct(TicketPrinterService $ticketPrinter)
    {
        $this->ticketPrinter = $ticketPrinter;
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $products = Product::whereIn('id', array_keys($cart))->get();
        $total = 0;
        foreach ($products as $product) {
            $product->quantity = $cart[$product->id];
            $total += $product->price * $product->quantity;
        }

        return view('checkout.index', compact('products', 'total'));
    }

    public function processStripe(Request $request)
    {
        $cart = session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();
        
        $lineItems = [];
        $total = 0;

        foreach ($products as $product) {
            $quantity = $cart[$product->id];
            $total += $product->price * $quantity;
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $product->name,
                    ],
                    'unit_amount' => $product->price * 100,
                ],
                'quantity' => $quantity,
            ];
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel'),
        ]);

        // Crear pedido pendiente
        $order = Order::create([
            'user_id' => auth()->id(),
            'total' => $total,
            'payment_method' => 'stripe',
            'payment_status' => 'pending',
            'payment_id' => $session->id,
        ]);

        foreach ($products as $product) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $cart[$product->id],
                'price' => $product->price,
            ]);
        }

        return redirect($session->url);
    }

    public function processPayPal(Request $request)
    {
        $cart = session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();
        $total = 0;
        foreach ($products as $product) {
            $total += $product->price * $cart[$product->id];
        }

        Log::info('Iniciado proceso PayPal', ['total' => $total]);

        try {
            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $paypalToken = $provider->getAccessToken();

            $response = $provider->createOrder([
                "intent" => "CAPTURE",
                "purchase_units" => [
                    0 => [
                        "amount" => [
                            "currency_code" => "USD",
                            "value" => number_format($total, 2, '.', '')
                        ]
                    ]
                ],
                "application_context" => [
                    "cancel_url" => route('checkout.cancel'),
                    "return_url" => route('checkout.success')
                ]
            ]);

            Log::info('Respuesta PayPal', ['response' => $response]);

            if (isset($response['id']) && $response['id'] != null) {
                Log::info('Orden PayPal creada exitosamente', ['order_id' => $response['id']]);
                
                // Crear pedido pendiente
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'total' => $total,
                    'payment_method' => 'paypal',
                    'payment_status' => 'pending',
                    'payment_id' => $response['id'],
                ]);

                foreach ($products as $product) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $cart[$product->id],
                        'price' => $product->price,
                    ]);
                }

                foreach ($response['links'] as $links) {
                    if ($links['rel'] == 'approve') {
                        Log::info('Redirigiendo a PayPal para aprobación', ['url' => $links['href']]);
                        return redirect()->away($links['href']);
                    }
                }
            } else {
                Log::error('Error en creación de orden PayPal. Respuesta completa:', ['response' => $response]);
            }
        } catch (\Exception $e) {
            Log::error('Excepción en PayPal', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return redirect()->route('checkout.cancel')->with('error', 'No se pudo iniciar el proceso de pago con PayPal.');
    }

    public function success(Request $request)
    {
        $paymentId = $request->get('session_id') ?? $request->get('token'); 
        
        $order = Order::where('payment_id', $paymentId)->with('items.product', 'user')->first();
        
        if ($order) {
            if ($order->payment_status !== 'paid') {
                $order->update(['payment_status' => 'paid']);
            }
        } else {
            // Si no se encuentra por paymentId directo, intentar buscar el último pedido pendiente del usuario autenticado
            // Esto es un fallback en caso de que los IDs no coincidan exactamente en la redirección
            $order = Order::where('user_id', auth()->id())
                          ->where('payment_status', 'pending')
                          ->latest()
                          ->with('items.product', 'user')
                          ->first();
            
            if ($order) {
                $order->update(['payment_status' => 'paid']);
            }
        }

        session()->forget('cart');

        return view('checkout.success', compact('order'));
    }

    public function cancel()
    {
        return view('checkout.cancel');
    }

    public function printTicket($orderId)
    {
        $order = Order::where('id', $orderId)->with('items.product', 'user')->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Pedido no encontrado'], 404);
        }

        $success = $this->ticketPrinter->printOrder($order);

        if ($success) {
            return response()->json(['success' => true, 'message' => 'Ticket enviado a la impresora']);
        } else {
            return response()->json(['success' => false, 'message' => 'Error al imprimir el ticket. Verifique la conexión.'], 500);
        }
    }
}
