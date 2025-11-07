<div class="col-12 col-md-4">
    <div class="card card-bg category-card h-100 border-0 shadow-sm text-center">
        <img class="card-img-top" src="{{ asset('storage/' . $category->image_url) }}"
            alt="Colección de {{ strtolower($category->name) }}">
        <div class="card-body">
            <h3>{{ $category->name }}</h3>
            <p class="card-text text-muted">{{ $category->description }}</p>
            <a href="{{ route('products') }}#{{ $category->slug }}" class="custom-btn btn-outline-custom btn-small">
                Ver {{ strtolower($category->name) }}
            </a>
        </div>
    </div>
</div>
