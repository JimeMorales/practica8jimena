@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <div class="">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0 fw-bold text-primary">{{ __('Dashboard - Nuestros Productos') }}</h3>
                    <div class="text-end">
                        <p class="mb-0 text-muted">¡Hola, <strong>{{ Auth::user()->name }}</strong>!</p>
                    </div>
                </div>

                <div class="row justify-content-center mb-5">
                    <div class="col-md-8 col-lg-6">
                        <form action="{{ route('home') }}" method="GET" class="search-form">
                            <div class="input-group search-pill shadow-sm">
                                <span class="input-group-text border-0 ps-4" id="search-icon">
                                    <i class="bi bi-search text-primary fs-5"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-0 py-3" 
                                    placeholder="Buscar productos..." 
                                    value="{{ request('search') }}" 
                                    aria-label="Buscar producto" aria-describedby="search-icon">
                                <button class="btn btn-primary px-4 fw-bold rounded-pill-end" type="submit">
                                    Buscar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                @if($search && $products->isEmpty())
                    <div class="row justify-content-center mb-5 mt-n4">
                        <div class="col-md-8 text-center">
                            <div class="alert alert-light border-0 shadow-sm rounded-4 py-4">
                                <i class="bi bi-search fs-1 d-block mb-3 text-muted opacity-50"></i>
                                <h4 class="fw-bold">No encontramos coincidencias</h4>
                                <p class="text-muted mb-4">No hay resultados para "<strong>{{ $search }}</strong>".</p>
                                <a href="{{ route('home') }}" class="btn btn-outline-primary rounded-pill px-5 py-2 fw-bold">
                                    <i class="bi bi-arrow-left-circle me-2"></i> Ver todos
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="row row-cols-1 row-cols-md-4 g-4">
                    @forelse($products as $product)
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0 border-top border-4 border-primary">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 180px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-dark mb-1">{{ $product->name }}</h5>
                                    <p class="card-text text-muted small mb-2">{{ Str::limit($product->description, 60) }}</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="fs-5 fw-bold text-primary">${{ number_format($product->price, 2) }}</span>
                                        <button type="button" class="btn btn-outline-primary btn-sm add-to-cart" data-id="{{ $product->id }}">
                                            <i class="bi bi-cart-plus-fill me-1"></i> Añadir
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <p class="text-muted fs-4">No hay productos disponibles por ahora.</p>
                        </div>
                    @endforelse
                </div>
                
                <div class="d-flex justify-content-center mt-5">
                    {{ $products->appends(['search' => request('search')])->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="cartToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="toastMessage">
        ¡Excelente elección! Producto agregado.
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
    .search-pill {
        background: #fff;
        border-radius: 50px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
        padding-left: 10px;
        overflow: hidden;
    }
    .search-pill:focus-within {
        border-color: #0d6efd;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }
    .rounded-pill-end {
        border-radius: 0 50px 50px 0 !important;
    }
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 12px;
        overflow: hidden;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    $('.add-to-cart').on('click', function() {
        const productId = $(this).data('id');
        const button = $(this);
        
        button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

        $.ajax({
            url: "{{ route('cart.add') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                product_id: productId
            },
            success: function(response) {
                if (response.success) {
                    // Redirigir directamente al carrito
                    window.location.href = "{{ route('cart.index') }}";
                }
            },
            error: function() {
                alert('Hubo un error al agregar el producto.');
                button.prop('disabled', false).html('<i class="bi bi-cart-plus me-1"></i> Añadir');
            }
        });
    });
});
</script>
@endpush
