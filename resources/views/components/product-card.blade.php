<div class="col d-flex justify-content-center">
    <div class="card card-bg h-100 product-card"
         data-product-id="{{ $product->id }}"
         data-id="{{ $product->sku }}"
         data-nombre="{{ $product->name }}"
         data-precio="{{ $product->price }}"
         data-descripcion="{{ $product->short_description }}"
         data-stock="{{ $product->stock_quantity }}"
         data-categoria="{{ $product->category->slug }}"
         data-imagen="{{ $getPrimaryImage() }}"
         data-fecha-alta="{{ $product->created_at->format('Y-m-d') }}">

        <img class="card-img-top card-img-fixed"
            src="{{ asset($getPrimaryImage()) }}"
            alt="{{ $product->name }}">

        <div class="card-body p-4 card-body-fixed">
            <div class="text-center">
                <h2 class="custom-h2">{{ $product->name }}</h2>
                <p class="text-muted">{{ $product->short_description }}</p>
                <div class="fw-semibold">€{{ number_format($product->price, 2, ',', '.') }}</div>
                @if($showBadge)
                    <span class="badge text-bg-light mt-2">{{ $product->category->name }}</span>
                @endif
            </div>
        </div>

        <div class="card-footer custom-card-footer">
            <div class="d-grid gap-2 d-md-flex ">
                <a class="custom-btn btn-outline-custom btn-small btn-flex" href="{{ route('cart') }}">
                    <i class="bi bi-cart-fill me-1"></i> Agregar
                </a>
                <a class="custom-btn btn-primary-custom btn-small btn-flex"
                    href="{{ route('product', $product->id) }}">Ver detalles</a>
            </div>
        </div>
    </div>
</div>
