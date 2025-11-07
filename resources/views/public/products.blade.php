@extends('layouts.public')

@section('title', 'Catálogo — Barcino Atelier')

@section('active-products', 'active')

@section('content')
<!-- Header -->
    <header class="py-4  border-bottom">
        <div class="container">
            <h1 class="custom-h1 text-center mb-5">Joyas Artesanales Únicas</h1>

            <!-- Filtros: categoría -->
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <button class="btn-outline-custom active" data-filter="all">Todas</button>
                @foreach($categories as $category)
                    <button class="btn-outline-custom" data-filter="{{ $category->slug }}">{{ $category->name }}</button>
                @endforeach
            </div>
        </div>
    </header>

    <!-- Grid de Productos -->
    <main class="py-5 parallax-section">
        <div class="container px-4 px-lg-5 mt-5">
            <div id="gridProductos"
                class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4 justify-content-center">

                @forelse($products as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">No hay productos disponibles en este momento.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </main>

    <!-- Toast de notificación -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        @if(session('success'))
            <div id="successToast" class="toast custom-success-toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif
    </div>

    <!-- Footer estudiante -->
    <x-footer />
@endsection

@push('scripts')
    <script src="{{ asset('js/products.js') }}"></script>
    <script src="{{ asset('js/cart-toast.js') }}"></script>
@endpush
