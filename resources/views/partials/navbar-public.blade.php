<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container px-4 px-lg-5">
        <a class="brand-name" href="{{ route('home') }}">
            <img src="{{ asset('storage/imgs/logo.webp') }}" alt="Barcino Atelier">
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
                @guest('web')
                    <li id="navGuest" class="nav-item">
                        <a class="nav-link custom-nav-link" href="{{ route('login') }}"><i
                                class="bi bi-box-arrow-in-right me-1"></i> Ingresar</a>
                    </li>
                @endguest
                @auth('web')
                    <li id="navUser" class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle custom-nav-link custom-dropdown-toggle" href="#"
                            data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> <span id="navProfileName">{{ auth('web')->user()->first_name }}</span>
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
