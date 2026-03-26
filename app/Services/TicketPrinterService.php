<?php

namespace App\Services;

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\CapabilityProfile;
use Illuminate\Support\Facades\Log;

class TicketPrinterService
{
    protected $printerName;

    public function __construct()
    {
        // El nombre de la impresora configurada en Windows
        // Según captura del usuario: "POS-58-Series"
        $this->printerName = "POS-58-Series";
    }

    public function printOrder($order)
    {
        try {
            $connector = new WindowsPrintConnector($this->printerName);
            $printer = new Printer($connector);

            /* Initialize */
            $printer->initialize();

            /* HEADER */
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->selectPrintMode(Printer::MODE_DOUBLE_WIDTH);
            $printer->text("LUDIKA\n");
            $printer->selectPrintMode();
            $printer->text("Aprender Jugando\n");
            $printer->text("Tel: +52 987 654 3210\n");
            $printer->text(str_repeat("-", 32) . "\n");
            $printer->setEmphasis(true);
            $printer->text("COMPROBANTE DE PAGO\n");
            $printer->setEmphasis(false);
            $printer->feed();

            /* INFO */
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("FECHA: " . $order->created_at->format('d/m/Y H:i') . "\n");
            $printer->text("CLIENTE: " . strtoupper($order->user->name) . "\n");
            $printer->text("EMAIL: " . strtoupper($order->user->email) . "\n");
            $printer->text("PEDIDO: #" . $order->id . "\n");
            $printer->text("PAGO EN: " . strtoupper($order->payment_method) . "\n");
            $printer->text(str_repeat("-", 32) . "\n");

            /* ITEMS */
            $printer->setEmphasis(true);
            // POS-58 typical width is 32 columns
            // ARTICULO (16)  CANT (4)  TOTAL (12)
            $printer->text(str_pad("ARTICULO", 16) . str_pad("CANT.", 6, " ", STR_PAD_LEFT) . str_pad("TOTAL", 10, " ", STR_PAD_LEFT) . "\n");
            $printer->setEmphasis(false);

            foreach ($order->items as $item) {
                $name = substr($item->product->name, 0, 15);
                $qty = $item->quantity;
                $total = number_format($item->price * $item->quantity, 2);
                
                $printer->text(
                    str_pad(strtoupper($name), 16) . 
                    str_pad($qty, 6, " ", STR_PAD_LEFT) . 
                    str_pad("$" . $total, 10, " ", STR_PAD_LEFT) . 
                    "\n"
                );
            }

            $printer->text(str_repeat("-", 32) . "\n");

            /* TOTAL */
            $printer->setJustification(Printer::JUSTIFY_RIGHT);
            $printer->setEmphasis(true);
            $printer->text("TOTAL: $" . number_format($order->total, 2) . "\n");
            $printer->setEmphasis(false);
            $printer->feed();

            /* FOOTER */
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setEmphasis(true);
            $printer->text("¡Gracias por elegir Ludika!\n");
            $printer->setEmphasis(false);
            $printer->text("\"Creando momentos magicos con\njuegos de mesa artesanales.\nPorque jugar es la forma mas\ndivertida de aprender.\"\n");
            $printer->text("www.ludika.com\n");
            $printer->feed(2);

            $printer->text("SOMOS\n");
            $printer->setEmphasis(true);
            $printer->text("LUDIKA\n");
            $printer->setEmphasis(false);
            $printer->feed(3);

            /* Close printer */
            $printer->cut();
            $printer->close();

            return true;
        } catch (\Exception $e) {
            Log::error("Error de impresion POS: " . $e->getMessage());
            return false;
        }
    }
}
