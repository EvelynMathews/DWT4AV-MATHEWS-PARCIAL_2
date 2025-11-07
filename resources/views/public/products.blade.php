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

    <!-- Footer estudiante -->
    <x-footer />
@endsection

@push('scripts')
    <script src="{{ asset('js/products.js') }}"></script>
@endpush
