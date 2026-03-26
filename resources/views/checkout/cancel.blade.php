@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3 text-center p-5">
                <div class="mb-4">
                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 5rem;"></i>
                </div>
                <h2 class="fw-bold text-danger mb-3">Pago Cancelado</h2>
                <p class="text-muted mb-4 fs-5">El proceso de pago ha sido cancelado. No se ha realizado ningún cobro.</p>
                <div>
                    <a href="{{ route('cart.index') }}" class="btn btn-primary btn-lg rounded-pill px-5">
                        Volver al carrito
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
