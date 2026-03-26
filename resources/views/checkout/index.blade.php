@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0"><i class="bi bi-credit-card me-2"></i> Finalizar Compra</h4>
                </div>

                <div class="card-body p-4 text-center">
                    <h5 class="mb-4">Resumen del Pedido</h5>
                    <p class="fs-4 fw-bold text-primary">Total a pagar: ${{ number_format($total, 2) }}</p>
                    
                    <hr class="my-4">
                    
                    <h6 class="mb-3">Selecciona tu método de pago</h6>
                    
                    <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                        <form action="{{ route('checkout.stripe') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                                <i class="bi bi-stripe me-2"></i> Pagar con Stripe
                            </button>
                        </form>
                        
                        <form action="{{ route('checkout.paypal') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-info btn-lg px-4 rounded-pill">
                                <i class="bi bi-paypal me-2"></i> Pagar con PayPal
                            </button>
                        </form>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('cart.index') }}" class="text-muted text-decoration-none">
                            <i class="bi bi-arrow-left me-1"></i> Volver al carrito
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
