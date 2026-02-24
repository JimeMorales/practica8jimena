<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Mostrar el contenido del carrito
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $products = [];
        $total = 0;

        if (!empty($cart)) {
            $products = Product::whereIn('id', array_keys($cart))->get();
            foreach ($products as $product) {
                $product->quantity = $cart[$product->id];
                $total += $product->price * $product->quantity;
            }
        }

        return view('cart.index', compact('products', 'total'));
    }

    /**
     * Agregar un producto al carrito
     */
    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $product = Product::findOrFail($productId);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]++;
        } else {
            $cart[$productId] = 1;
        }

        session()->put('cart', $cart);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => '¡Producto ' . $product->name . ' agregado exitosamente!',
                'cart_count' => count($cart)
            ]);
        }

        return redirect()->back()->with('success', '¡Producto ' . $product->name . ' agregado exitosamente!');
    }

    /**
     * Eliminar un producto del carrito
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Producto eliminado del carrito.');
    }

    /**
     * Actualizar la cantidad de un producto en el carrito
     */
    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');
            $cart[$request->id] = $request->quantity;
            session()->put('cart', $cart);
            session()->flash('success', 'Carrito actualizado correctamente.');
        }
    }
}
