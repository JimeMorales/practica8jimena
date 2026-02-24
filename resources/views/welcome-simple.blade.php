@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="">
                <h3 class="mb-4 text-center">{{ __('Nuestros Productos') }}</h3>

                <div class="row justify-content-center mb-5">
                    <div class="col-md-8 col-lg-6">
                        <form action="{{ route('welcome') }}" method="GET" class="search-form">
                            <div class="input-group search-pill shadow-sm">
                                <span class="input-group-text border-0 ps-4" id="search-icon">
                                    <i class="bi bi-search text-primary fs-5"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-0 py-3" 
                                    placeholder="¿Qué producto estás buscando hoy?" 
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
                                <p class="text-muted mb-4">No hay resultados para "<strong>{{ $search }}</strong>". Intenta con otro nombre o limpia el filtro.</p>
                                <a href="{{ route('welcome') }}" class="btn btn-outline-primary rounded-pill px-5 py-2 fw-bold">
                                    <i class="bi bi-arrow-left-circle me-2"></i> Ver todos los productos
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="row row-cols-1 row-cols-md-4 g-4">
                    @forelse($products as $product)
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">{{ $product->name }}</h5>
                                    <p class="card-text text-muted small">{{ Str::limit($product->description, 100) }}</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="fs-5 fw-bold text-dark">${{ number_format($product->price, 2) }}</span>
                                        @auth
                                            <button type="button" class="btn btn-primary btn-sm add-to-cart" data-id="{{ $product->id }}">
                                                <i class="bi bi-cart-plus-fill me-1"></i> Añadir
                                            </button>
                                        @else
                                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                                                <i class="bi bi-cart-plus-fill me-1"></i> Añadir
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p class="text-muted">No hay productos disponibles en este momento.</p>
                        </div>
                    @endforelse
                </div>
                
                <div class="d-flex justify-content-center mt-4">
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
        Producto agregado exitosamente.
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
    .gap-3 {
        gap: 1rem;
    }
    .d-flex {
        display: flex;
    }
    .card {
        transition: all 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .search-pill {
        background: #fff;
        border-radius: 50px;
        border: 2px solid #f0f0f0;
        transition: all 0.3s ease;
        padding-left: 10px;
        overflow: hidden;
    }
    .search-pill:focus-within {
        border-color: #0d6efd;
        box-shadow: 0 0.5rem 1.5rem rgba(13, 110, 253, 0.15) !important;
        transform: translateY(-2px);
    }
    .rounded-pill-end {
        border-radius: 0 50px 50px 0 !important;
        margin: 2px;
    }
    .search-pill input:focus {
        box-shadow: none;
        outline: none;
    }
    .search-pill .input-group-text {
        background: transparent;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

@auth
    // OPCIONAL: Eliminar redirección automática al dashboard si se quiere navegar
    /*
    setTimeout(function() {
        window.location.href = "{{ route('home') }}";
    }, 2000);
    */
@endauth

</script>
@endpush
