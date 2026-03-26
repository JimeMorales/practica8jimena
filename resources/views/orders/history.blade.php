@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="mb-4"><i class="bi bi-clock-history me-2"></i>Historial de Compras</h2>
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($orders->isEmpty())
                <div class="alert alert-info text-center">
                    No tienes compras registradas en tu historial.
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="btn btn-primary">Ver Productos</a>
                </div>
            @else
                @foreach($orders as $order)
                    <div class="card mb-4 shadow-sm" style="border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05) !important;">
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center text-white" style="background-color: #E10098;">
                            <div class="mb-2 mb-md-0">
                                <strong>Pedido #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong><br>
                                <small class="text-white-50"><i class="bi bi-calendar3"></i> {{ $order->created_at->format('d M Y, h:i A') }}</small>
                            </div>
                            <div class="text-end">
                                <span class="badge {{ $order->payment_status == 'paid' ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-3 py-2 ms-2">
                                    {{ $order->payment_status == 'paid' ? 'Pagado' : ucfirst($order->payment_status) }}
                                </span>
                                <br>
                                <strong class="fs-5 mt-1 d-block">Total: ${{ number_format($order->total, 2) }}</strong>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                @foreach($order->items as $item)
                                    <li class="list-group-item d-flex flex-wrap align-items-center p-3">
                                        @if($item->product && $item->product->hasImage())
                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="img-thumbnail me-3 rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover; border-color: #fce4ec;">
                                        @else
                                            <div class="bg-light text-secondary d-flex align-items-center justify-content-center fw-bold me-3 rounded shadow-sm" style="width: 80px; height: 80px; border: 1px dashed #ccc;">
                                                <i class="bi bi-image" style="font-size: 1.5rem;"></i>
                                            </div>
                                        @endif
                                        
                                        <div class="flex-grow-1 min-width-0">
                                            <h5 class="mb-1 text-truncate" style="color: #333;">{{ $item->product ? $item->product->name : 'Producto No Disponible' }}</h5>
                                            <p class="mb-0 text-muted">
                                                <span class="badge bg-light text-dark border me-2">Cant: {{ $item->quantity }}</span>
                                                <span class="text-primary fw-bold">${{ number_format($item->price, 2) }}</span> / u
                                            </p>
                                        </div>
                                        <div class="text-end ms-3 mt-2 mt-md-0">
                                            <span class="text-muted d-block" style="font-size: 0.85rem;">Subtotal</span>
                                            <strong class="fs-5" style="color: #E10098;">${{ number_format($item->quantity * $item->price, 2) }}</strong>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="card-footer bg-light d-flex justify-content-between align-items-center px-4 py-3">
                            <div>
                                <small class="text-muted"><i class="bi bi-credit-card me-1"></i>Pago: {{ ucfirst($order->payment_method ?? 'N/A') }}</small>
                                @if($order->payment_id)
                                    <br><small class="text-muted" style="font-size: 0.75em;">Ref: {{ $order->payment_id }}</small>
                                @endif
                            </div>
                            <div>
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="printReceipt({{ $order->id }})">
                                    <i class="bi bi-printer"></i> Imprimir Ticket
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function printReceipt(orderId) {
    if (confirm('¿Desea imprimir el ticket de esta compra en la impresora POS?')) {
        fetch(`/checkout/print/${orderId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Ticket enviado a la impresora exitosamente.');
            } else {
                alert('Error: ' + (data.message || 'No se pudo imprimir el ticket.'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ocurrió un error de red al intentar imprimir.');
        });
    }
}
</script>
@endpush
@endsection
