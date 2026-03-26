@extends('layouts.app')

@section('content')
<div class="container no-print py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow border-0 rounded-4 overflow-hidden">
                <!-- Encabezado Verde -->
                <div class="bg-success text-white text-center py-4 px-3">
                    <div class="mb-2">
                        <i class="bi bi-check-circle-fill" style="font-size: 3.5rem;"></i>
                    </div>
                    <h2 class="fw-bold mb-1">¡Pago Exitoso!</h2>
                    <p class="mb-0 opacity-75 text-lowercase">Gracias por tu compra, {{ $order->user->name ?? 'Invitado' }}</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <p class="text-muted fw-bold mb-1 fs-5">ID del Pedido: #{{ $order->id ?? '00' }}</p>
                        <h1 class="display-3 fw-bold text-success">${{ number_format($order->total, 2) }}</h1>
                    </div>

                    <div class="order-summary mb-4">
                        <h6 class="fw-bold border-bottom pb-2 mb-3">Resumen del Pedido</h6>
                        @if(isset($order))
                            @foreach($order->items as $item)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted text-uppercase">{{ $item->product->name }} x {{ $item->quantity }}</span>
                                <span class="fw-bold">${{ number_format($item->price * $item->quantity, 2) }}</span>
                            </div>
                            @endforeach
                        @endif
                        <hr class="mt-4">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted fw-bold">Método de Pago:</span>
                            <span class="text-muted">{{ ucfirst($order->payment_method ?? 'N/A') }}</span>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="d-grid gap-3">
                        <button id="btnDirectPrint" onclick="printPos({{ $order->id ?? 0 }})" class="btn btn-primary btn-lg py-3 rounded-pill fw-bold d-flex align-items-center justify-content-center shadow-sm">
                            <i class="bi bi-receipt me-2 fs-4"></i> IMPRESIÓN DIRECTA (POS)
                        </button>

                        <button id="btnPrint" onclick="window.print()" class="btn btn-success btn-lg py-3 rounded-pill fw-bold d-flex align-items-center justify-content-center shadow-sm opacity-75">
                            <i class="bi bi-printer-fill me-2 fs-4"></i> Vista Previa (PDF/Manual)
                        </button>
                        
                        <a href="{{ route('welcome') }}" class="btn btn-outline-primary btn-lg py-3 rounded-pill fw-bold d-flex align-items-center justify-content-center">
                            <i class="bi bi-house-door me-2 fs-4"></i> Volver al Inicio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(isset($order))
<!-- Ticket Imprimible (Independiente de Bootstrap para imprimir) -->
<div id="printable-ticket" style="font-family: 'Courier New', Courier, monospace; color: black !important; background: white !important;">
    <div style="text-align: center;">
        <h3 style="margin: 0; text-transform: uppercase;">Lúdika</h3>
        <p style="margin: 0; font-size: 10px;">Aprender Jugando</p>
        <p style="margin: 0; font-size: 10px;">Tel: +52 987 654 3210</p>
        <div style="border-bottom: 2px solid black; margin: 10px 0;"></div>
        <h4 style="margin: 0; font-weight: bold;">COMPROBANTE DE PAGO</h4>
    </div>

    <div style="margin-top: 15px; font-size: 11px;">
        <p style="margin: 2px 0;"><strong>FECHA:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
        <p style="margin: 2px 0;"><strong>CLIENTE:</strong> {{ strtoupper($order->user->name) }}</p>
        <p style="margin: 2px 0;"><strong>EMAIL:</strong> {{ strtoupper($order->user->email ?? '') }}</p>
        <p style="margin: 2px 0;"><strong>PEDIDO:</strong> #{{ $order->id }}</p>
        <p style="margin: 2px 0;"><strong>PAGO EN:</strong> {{ strtoupper($order->payment_method) }}</p>
    </div>

    <div style="border-bottom: 1px solid black; margin: 10px 0;"></div>

    <table style="width: 100%; font-size: 11px; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px dashed black;">
                <th style="text-align: left; padding-bottom: 5px;">ARTICULO</th>
                <th style="text-align: center; padding-bottom: 5px;">CANT</th>
                <th style="text-align: right; padding-bottom: 5px;">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td style="padding: 5px 0;">{{ strtoupper(substr($item->product->name, 0, 15)) }}</td>
                <td style="text-align: center;">{{ $item->quantity }}</td>
                <td style="text-align: right;">${{ number_format($item->price * $item->quantity, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="border-bottom: 1px solid black; margin: 10px 0;"></div>

    <div style="text-align: right; font-weight: bold; font-size: 14px;">
        TOTAL: ${{ number_format($order->total, 2) }}
    </div>

    <div style="margin-top: 30px; text-align: center; font-size: 10px;">
        <p style="font-weight: bold; margin-bottom: 5px;">¡Gracias por elegir Lúdika!</p>
        <p style="margin: 0; line-height: 1.2;">
            "Creando momentos mágicos con juegos de mesa artesanales para niños."
        </p>
        <p style="margin-top: 10px;">www.lúdika.com</p>
    </div>

    <div style="margin-top: 30px; text-align: center;">
        <p style="margin: 0; letter-spacing: 2px; font-size: 10px;">SOMOS</p>
        <h4 style="margin: 0; text-transform: uppercase;">Lúdika</h4>
    </div>
</div>

<style>
    body {
        background-color: #f8fbf9;
    }
    .btn-success {
        background-color: #198754;
        border-color: #198754;
    }
    .btn-success:hover {
        background-color: #157347;
    }
    .border-dashed {
        border-style: dashed !important;
    }
    
    /* Ocultar ticket en pantalla */
    #printable-ticket {
        display: none;
    }
    
    /* Estilos para impresión */
    @media print {
        @page {
            margin: 0;
            size: 58mm auto !important;
        }
        
        /* OCULTAR ELEMENTOS ESPECIFICOS */
        nav, footer, .navbar, .no-print, .btn, .bg-success, .card-body:not(#printable-ticket) {
            display: none !important;
        }

        /* EVITAR OCULTAR PADRES DEL TICKET */
        #app, main, body {
            margin: 0 !important;
            padding: 0 !important;
            width: 58mm !important;
            max-width: 58mm !important;
            background: white !important;
            overflow: visible !important;
            display: block !important;
        }

        #printable-ticket {
            display: block !important;
            visibility: visible !important;
            width: 58mm !important;
            padding: 2mm !important;
            margin: 0 !important;
            background: white !important;
            border: none !important;
        }
    }
</style>

<script>
    function printPos(orderId) {
        if (orderId === 0) return;
        
        const btn = document.getElementById('btnDirectPrint');
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>IMPRIMIENDO...';

        fetch(`/checkout/print/${orderId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('¡Ticket enviado correctamente a la impresora POS-58-Series!');
            } else {
                alert('Error al imprimir: ' + data.message + '\n\nVerifica que la impresora "POS-58-Series" esté conectada.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error de conexión con el servidor de impresión.');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        });
    }
</script>
@endif
@endsection
