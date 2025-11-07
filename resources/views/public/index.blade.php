@extends('layouts.public')

@section('title', 'Barcino Atelier — Joyas Artesanales')

@section('active-home', 'active')

@section('content')
    <section class="hero-section">
        <div class="video-container">
            <video id="heroVideo" class="hero-video" autoplay muted loop playsinline preload="metadata"
                poster="{{ asset('storage/imgs/fallback.webp') }}" data-src-mobile="{{ asset('storage/videos/banner-video-mobile.mp4') }}"
                data-src-desktop="{{ asset('storage/videos/banner-video-desktop.mp4') }}">
                <img src="{{ asset('storage/imgs/fallback.webp') }}"
                    alt="Barcino Atelier - Joyería artesanal barcelonesa con esencia mediterránea"
                    class="hero-fallback">
            </video>
        </div>

        <div class="hero-overlay">
            <div class="hero-content">
                <h1 class="display-4 fw-bold mb-3">DELICADEZA HECHA A MANO</h1>
                <p class="lead mb-4">Joyería artesanal con esencia mediterránea, creada en Barcelona.</p>
                <a href="{{ route('products') }}" class="custom-btn btn-light-custom btn-large padding-x padding-y">Descubrir
                    colección</a>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="{{ asset('storage/imgs/casa-batllo-techo.webp') }}"
                        alt="Detalle arquitectónico de Casa Batlló que inspira las creaciones artesanales de Barcino Atelier"
                        class="img-fluid rounded shadow">
                </div>
                <div class="col-md-6">
                    <h2 class="mb-3">Artesanía con Historia</h2>
                    <p class="text-muted">
                        En Barcino Atelier creamos joyas únicas inspiradas en la rica herencia cultural de Barcelona.
                        Cada pieza es elaborada manualmente por nuestros artesanos, utilizando técnicas tradicionales
                        combinadas con diseños contemporáneos. Nuestras joyas reflejan el carácter mediterráneo
                        y la esencia vibrante de nuestra ciudad.
                    </p>
                    <a href="{{ route('about') }}#nuestra-historia" class="custom-btn btn-outline-custom margin-top">Conoce
                        nuestra
                        historia</a>
                </div>
            </div>
        </div>
    </section>

    <section id="explore" class="parallax-section py-5 ">
        <div class="container px-4 px-lg-5 mt-5">
            <h2 class="text-center mb-5">Nuestras Joyas Favoritas</h2>
            <p class="text-center text-muted mb-4">Piezas seleccionadas por nuestros artesanos</p>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 justify-content-center">

                @foreach($featuredProducts as $product)
                    <x-product-card :product="$product" :show-badge="false" />
                @endforeach

            </div>

            <div class="text-center mt-3">
                <a href="{{ route('products') }}" class="custom-btn btn-secondary-custom btn-small">Ver colección completa</a>
            </div>

        </div>
    </section>

    <section class="pb-5 pt-5">
        <div class="container">
            <h2 class="text-center mb-4">Categorías Populares</h2>
            <div class="row g-4">
                @foreach($categories as $category)
                    <x-category-card :category="$category" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="parallax-section py-5 ">
        <div class="container">
            <div class="text-center mb-3">
                <h2 class="mb-1">Joyería Sostenible Hecha A Mano</h2>
                <p class="text-muted mb-0">Materiales éticos y procesos artesanales responsables.</p>
            </div>
            <img class="img-fluid rounded-3 shadow img-centered" src="{{ asset('storage/imgs/about-us/carousel/carousel2.webp') }}"
                alt="Proceso artesanal sostenible en el taller de Barcino Atelier con herramientas tradicionales">
            <div class="text-center mt-3">
                <a href="{{ route('about') }}#nuestro-proceso" class="custom-btn btn-secondary-custom btn-small">Conoce nuestro
                    proceso</a>
            </div>
        </div>
    </section>

    <section class="pt-5">
        <div class="container">
            <div class="card-bg p-4 p-md-5">
                <div class="row align-items-center g-4">
                    <div class="col-12 col-md-5 text-center">
                        @if($limitedEditionCategory && $limitedEditionCategory->image_url)
                            <img class="img-fluid rounded limited-edition-img"
                                src="{{ asset('storage/' . $limitedEditionCategory->image_url) }}"
                                alt="Colección {{ $limitedEditionCategory->name }}">
                        @else
                            <img class="img-fluid rounded limited-edition-img"
                                src="{{ asset('storage/imgs/products/limited/collar-obelisco-buenos-aires.webp') }}"
                                alt="Colección Edición Limitada">
                        @endif
                    </div>
                    <div class="col-12 col-md-7 text-center text-md-start">
                        <h2 class="mb-2">{{ $limitedEditionCategory ? $limitedEditionCategory->name : 'Colección Edición Limitada' }}</h2>
                        <p class="text-muted mb-3">{{ $limitedEditionCategory && $limitedEditionCategory->description ? $limitedEditionCategory->description : 'Edición especial inspirada en el Barrio Gótico. Piezas únicas con detalles arquitectónicos.' }}</p>
                        <a href="{{ route('products') }}#edicion-limitada" class="custom-btn btn-outline-custom">Descubrir edición
                            limitada</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="modernism-section parallax-section py-5">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5 image-row">
                <div class="col">
                    <div class="modernism-image-wrapper">
                        <img src="{{ asset('storage/imgs/modernism/gaudi-legacy.webp') }}"
                            alt="Legado arquitectónico de Antoni Gaudí inspirando diseños de joyería contemporánea"
                            class="modernism-image">
                    </div>
                </div>
                <div class="col">
                    <div class="modernism-image-wrapper">
                        <img src="{{ asset('storage/imgs/modernism/modernism1.webp') }}"
                            alt="Detalles arquitectónicos modernistas que inspiran la joyería artesanal de Barcelona"
                            class="modernism-image">
                    </div>
                </div>
                <div class="col">
                    <div class="modernism-image-wrapper">
                        <img src="{{ asset('storage/imgs/modernism/modernism2.webp') }}"
                            alt="Elementos del modernismo catalán reflejados en joyas hechas a mano"
                            class="modernism-image">
                    </div>
                </div>
                <div class="col">
                    <div class="modernism-image-wrapper">
                        <img src="{{ asset('storage/imgs/modernism/modernism3.webp') }}"
                            alt="Formas orgánicas y curvas naturales del modernismo que se reflejan en las joyas artesanales"
                            class="modernism-image">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="modernism-content text-center">
                        <h2 class="modernism-title mb-4">Modernismo Catalán</h2>
                        <p class="modernism-text lead">
                            Nuestra joyería rinde homenaje al Modernismo catalán, movimiento artístico que floreció en
                            Barcelona
                            a finales del siglo XIX y principios del XX, con Antoni Gaudí como su máximo exponente.
                        </p>
                        <p class="modernism-text">
                            Inspirados en las formas orgánicas, los colores vibrantes y los detalles arquitectónicos que
                            caracterizan
                            este estilo, cada pieza de Barcino Atelier captura la esencia de obras maestras como la
                            Sagrada Familia,
                            el Park Güell y la Casa Batlló. El modernismo representa la libertad creativa, la conexión
                            con la naturaleza
                            y la búsqueda de la belleza a través de formas innovadoras, valores que compartimos en cada
                            joya que creamos.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

    <x-footer />
@endsection

@push('scripts')
    <script src="{{ asset('js/products.js') }}"></script>
    <script src="{{ asset('js/cart-toast.js') }}"></script>
@endpush
