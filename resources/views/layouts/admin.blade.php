<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — Barcino Atelier')</title>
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
            <a class="brand-name" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('assets/imgs/logo.webp') }}" alt="Barcino Atelier">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDash">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarDash">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item"><a class="nav-link custom-nav-link @yield('active-dashboard')" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link custom-nav-link @yield('active-products')" href="{{ route('admin.products.index') }}">Productos</a></li>
                    <li class="nav-item"><a class="nav-link custom-nav-link @yield('active-categories')" href="{{ route('admin.categories.index') }}">Categorías</a></li>
                    <li class="nav-item"><a class="nav-link custom-nav-link @yield('active-orders')" href="{{ route('admin.orders.index') }}">Órdenes</a></li>
                    <li class="nav-item"><a class="nav-link custom-nav-link @yield('active-users')" href="{{ route('admin.users.index') }}">Usuarios</a></li>
                </ul>

                <ul class="navbar-nav me-3">
                    <li id="navUser" class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle custom-nav-link custom-dropdown-toggle" href="#"
                            data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> <span id="navProfileName">{{ auth()->user()->first_name ?? 'Admin' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end custom-dropdown-menu">
                            <li><a class="dropdown-item custom-dropdown-item" href="{{ route('admin.profile') }}">Mi Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item custom-dropdown-item">Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    @stack('scripts')
</body>
</html>
