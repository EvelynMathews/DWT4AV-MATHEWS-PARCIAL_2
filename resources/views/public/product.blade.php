@extends('layouts.public')

@section('title', $product->name . ' — Barcino Atelier')

@section('content')
<section class="py-5">
        <div class="container px-4 px-lg-5 my-5">
            <div class="row gx-4 gx-lg-5 align-items-center">
                <div class="col-md-6 mb-5">
                    @php
                        $images = $product->images->sortBy('display_order');
                        $primaryImage = $images->where('is_primary', true)->first() ?? $images->first();
                    @endphp

                    <!-- Imagen principal -->
                    <div class="product-image-container mb-3">
                        <img id="mainProductImage" class="card-img-top"
                             src="{{ asset('storage/' . ($primaryImage ? $primaryImage->image_url : 'imgs/default.webp')) }}"
                             alt="{{ $product->name }}">
                    </div>

                    <!-- Galería -->
                    @if($images->count() > 1)
                        <div class="product-thumbnail-gallery d-flex gap-2 justify-content-center">
                            @foreach($images as $index => $image)
                                <img class="product-thumbnail {{ $image->is_primary ? 'active' : '' }}"
                                     src="{{ asset('storage/' . $image->image_url) }}"
                                     alt="{{ $image->alt_text ?? $product->name }}"
                                     data-main-image="{{ asset('storage/' . $image->image_url) }}">
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="col-md-6 ">
                    <div class="small mb-1">SKU: {{ $product->sku }}</div>
                    <h1 class="custom-h1">{{ $product->name }}</h1>
                    <div class="fs-5 mb-5">
                        <span class="custom-bold">€{{ number_format($product->price, 2, ',', '.') }}</span>
                    </div>
                    <p class="lead">{{ $product->description }}</p>

                    @if($product->stock_quantity > 0)
                        <div class="alert alert-success" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            Stock disponible: {{ $product->stock_quantity }} unidades
                        </div>
                    @else
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-x-circle me-2"></i>
                            Producto agotado
                        </div>
                    @endif

                    <form method="POST" action="{{ route('cart.add', $product->id) }}">
                        @csrf
                        <div class="d-flex flex-column align-items-start gap-3" data-max-stock="{{ $product->stock_quantity }}">
                            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-2">
                                <label  class="form-label mb-0">Cantidad:</label>
                                <div class="quantity-controls d-flex align-items-center">
                                    <button type="button" class="custom-btn btn-outline-custom btn-small quantity-btn" data-action="decrease" aria-label="Reducir cantidad">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="hidden" name="quantity" id="quantity-input" value="1">
                                    <span class="mx-2 fw-bold quantity-value" data-quantity="1">1</span>
                                    <button type="button" class="custom-btn btn-outline-custom btn-small quantity-btn" data-action="increase" aria-label="Aumentar cantidad">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="product-action-buttons">
                                <button type="submit" class="custom-btn btn-outline-custom btn-product">
                                    <i class="bi bi-cart-fill me-1"></i> Agregar
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Información adicional del producto -->
                    <div class="mt-4">
                        <h3 class="custom-h3">Detalles del producto</h3>
                        <ul class="list-unstyled">
                            @if($product->material)
                                <li><strong>Material:</strong> {{ $product->material }}</li>
                            @endif
                            @if($product->color)
                                <li><strong>Color:</strong> {{ $product->color }}</li>
                            @endif
                            @if($product->weight)
                                <li><strong>Peso:</strong> {{ $product->weight }}g</li>
                            @endif
                            @if($product->dimensions)
                                <li><strong>Dimensiones:</strong> {{ $product->dimensions }}</li>
                            @endif
                            @if($product->finish)
                                <li><strong>Acabado:</strong> {{ $product->finish }}</li>
                            @endif
                            @if($product->warranty_years)
                                <li><strong>Garantía:</strong> {{ $product->warranty_years }} años</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($relatedProducts->count() > 0)
        <section class="py-5 bg-light">
            <div class="container px-4 px-lg-5 mt-5">
                <h2 class="mb-4 fs-3 fs-md-2 text-break">Productos relacionados</h2>
                <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 justify-content-center">
                    @foreach($relatedProducts as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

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
    <script src="{{ asset('js/product.js') }}"></script>
    <script src="{{ asset('js/cart-toast.js') }}"></script>
@endpush
