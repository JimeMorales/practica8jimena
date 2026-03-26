@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0"><i class="bi bi-cart3 me-2"></i> Mi Carrito de Compras</h4>
                </div>

                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(count($products) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Producto</th>
                                        <th>Precio</th>
                                        <th>Cantidad</th>
                                        <th>Subtotal</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($product->image)
                                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                            <i class="bi bi-image text-muted"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <h6 class="mb-0 fw-bold">{{ $product->name }}</h6>
                                                        <small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>${{ number_format($product->price, 2) }}</td>
                                            <td>
                                                <input type="number" value="{{ $product->quantity }}" class="form-control quantity update-cart" data-id="{{ $product->id }}" min="1" style="width: 80px;" />
                                            </td>
                                            <td class="fw-bold">$<span class="product-subtotal">{{ number_format($product->price * $product->quantity, 2) }}</span></td>
                                            <td>
                                                <form action="{{ route('cart.remove', $product->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="bi bi-trash"></i> Eliminar
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold fs-5">Total:</td>
                                        <td colspan="2" class="fw-bold fs-5 text-primary">$<span id="cart-total">{{ number_format($total, 2) }}</span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('welcome') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="bi bi-arrow-left me-2"></i> Continuar comprando
                            </a>
                            <button type="button" class="btn btn-success rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#paymentModal">
                                Initializar Pago <i class="bi bi-credit-card ms-2"></i>
                            </button>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-cart-x text-muted opacity-25" style="font-size: 5rem;"></i>
                            <h4 class="mt-3 text-muted">Tu carrito está vacío</h4>
                            <p class="text-muted">Parece que aún no has agregado ningún producto.</p>
                            <a href="{{ route('welcome') }}" class="btn btn-primary rounded-pill px-5 mt-3">
                                Ir a la tienda
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Selección de Pago -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="paymentModalLabel"><i class="bi bi-shield-lock me-2"></i> Seleccionar Método de Pago</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="mb-4">Has seleccionado productos por un total de: <span class="fw-bold text-primary fs-5">${{ number_format($total, 2) }}</span></p>
                
                <div class="d-grid gap-3">
                    <form action="{{ route('checkout.stripe') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-lg w-100 py-3 rounded-3 shadow-sm d-flex align-items-center justify-content-center">
                            <i class="bi bi-stripe fs-4 me-3"></i> 
                            <div class="text-start">
                                <span class="d-block fw-bold">Stripe</span>
                                <small class="text-muted">Tarjeta de Crédito / Débito</small>
                            </div>
                        </button>
                    </form>

                    <form action="{{ route('checkout.paypal') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-info btn-lg w-100 py-3 rounded-3 shadow-sm d-flex align-items-center justify-content-center">
                            <i class="bi bi-paypal fs-4 me-3"></i>
                            <div class="text-start">
                                <span class="d-block fw-bold">PayPal</span>
                                <small class="text-muted">Pago seguro con PayPal</small>
                            </div>
                        </button>
                    </form>
                </div>
                
                <div class="mt-4 text-muted">
                    <small><i class="bi bi-info-circle me-1"></i> El pago se procesará de forma segura. Se generará una referencia bancaria única para tu pedido.</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script type="text/javascript">
  
    $(".update-cart").change(function (e) {
        e.preventDefault();
  
        var ele = $(this);
  
        $.ajax({
            url: '{{ route('cart.update') }}',
            method: "patch",
            data: {
                _token: '{{ csrf_token() }}', 
                id: ele.attr("data-id"), 
                quantity: ele.parents("tr").find(".quantity").val()
            },
            success: function (response) {
               window.location.reload();
            }
        });
    });
  
</script>
@endpush
