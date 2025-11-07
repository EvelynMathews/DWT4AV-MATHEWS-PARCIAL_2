<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Barcino Atelier — Joyas Artesanales')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Limelight&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/personalized.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container px-4 px-lg-5">
            <a class="brand-name" href="{{ route('home') }}">
                <img src="{{ asset('assets/imgs/logo.webp') }}" alt="Barcino Atelier">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item"><a class="nav-link custom-nav-link @yield('active-home')" href="{{ route('home') }}">Inicio</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle custom-nav-link custom-dropdown-toggle" id="navbarDropdown"
                            href="#" data-bs-toggle="dropdown">Colecciones</a>
                        <ul class="dropdown-menu custom-dropdown-menu">
                            <li><a class="dropdown-item custom-dropdown-item" href="{{ route('products') }}">Ver todas</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item custom-dropdown-item" href="{{ route('products') }}#collares">Collares</a></li>
                            <li><a class="dropdown-item custom-dropdown-item" href="{{ route('products') }}#brazaletes">Brazaletes</a></li>
                            <li><a class="dropdown-item custom-dropdown-item" href="{{ route('products') }}#aros">Aros</a></li>
                            <li><a class="dropdown-item custom-dropdown-item" href="{{ route('products') }}#limitada">Edición Limitada</a></li>
                            <li><a class="dropdown-item custom-dropdown-item" href="{{ route('products') }}#destacados">Destacados</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link custom-nav-link @yield('active-about')" href="{{ route('about') }}">Sobre nosotros</a></li>
                    <li class="nav-item"><a class="nav-link custom-nav-link @yield('active-contact')" href="{{ route('contact') }}">Contacto</a></li>
                </ul>

                <ul class="navbar-nav me-3">
                    @guest
                        <li id="navGuest" class="nav-item">
                            <a class="nav-link custom-nav-link" href="{{ route('login') }}"><i
                                    class="bi bi-box-arrow-in-right me-1"></i> Ingresar</a>
                        </li>
                    @endguest
                    @auth
                        <li id="navUser" class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle custom-nav-link custom-dropdown-toggle" href="#"
                                data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> <span id="navProfileName">{{ auth()->user()->first_name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end custom-dropdown-menu">
                                <li><a class="dropdown-item custom-dropdown-item" href="{{ route('profile') }}">Perfil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item custom-dropdown-item">Cerrar sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
                <a class="custom-btn btn-outline-custom" href="{{ route('cart') }}">
                    <i class="bi bi-cart3 me-1"></i> Carrito
                    <span class="badge custom-badge ms-1 rounded-pill" id="cart-badge">0</span>
                </a>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="custom-footer py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="custom-h5 mb-3">Barcino Atelier</h5>
                    <p class="text-muted">Creación de joyas artesanales únicas, inspiradas en el diseño modernista de Barcelona.</p>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="custom-h5 mb-3">Enlaces</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-muted text-decoration-none">Inicio</a></li>
                        <li class="mb-2"><a href="{{ route('products') }}" class="text-muted text-decoration-none">Productos</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}" class="text-muted text-decoration-none">Sobre nosotros</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}" class="text-muted text-decoration-none">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="custom-h5 mb-3">Contacto</h5>
                    <p class="text-muted mb-2"><i class="bi bi-geo-alt me-2"></i>Carrer de València, 293, Barcelona</p>
                    <p class="text-muted mb-2"><i class="bi bi-envelope me-2"></i>info@barcinoatelier.com</p>
                    <p class="text-muted"><i class="bi bi-phone me-2"></i>+34 933 456 789</p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="text-muted mb-0">&copy; 2024 Barcino Atelier. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetch('/cart/count')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('cart-badge');
                    if (badge) {
                        badge.textContent = data.count;
                    }
                })
                .catch(error => console.error('Error al obtener el contador del carrito:', error));
        });
    </script>
    @stack('scripts')
</body>
</html>
