@extends('layouts.auth')

@section('title', 'Admin Login — Barcino Atelier')

@section('body-class', 'login-body')

@section('content')
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center login-container">
                        <div class="col-lg-10">
                            <div class="card shadow-sm border-0 round-border login-card card-bg">
                                <div class="row g-0">
                                    <div class="col-md-6 login-image-container">
                                        <div class="login-image"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="card-body p-5">
                                            <div class="card-body card-bg border-0 pb-4">
                                                <h1 class="custom-h1 text-center font-weight-light my-4">Panel de Administración</h1>
                                                <p class="text-center text-muted small mb-0">Acceso exclusivo para administradores</p>
                                            </div>

                                            @if(session('success'))
                                                <div class="alert alert-success">
                                                    {{ session('success') }}
                                                </div>
                                            @endif

                                            @if($errors->any())
                                                <div class="alert alert-danger">
                                                    <ul class="mb-0">
                                                        @foreach($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            <form method="POST" action="{{ route('admin.login.attempt') }}">
                                                @csrf
                                                <div class="form-floating mb-3">
                                                    <input class="form-control @error('email') is-invalid @enderror" id="inputAdminEmail" name="email" type="email"
                                                        placeholder="admin@barcinoatelier.com" value="{{ old('email') }}" required>
                                                    <label for="inputAdminEmail">Correo de administrador</label>
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-floating mb-3">
                                                    <input class="form-control @error('password') is-invalid @enderror" id="inputAdminPassword" name="password" type="password" placeholder="Contraseña"
                                                        required>
                                                    <label for="inputAdminPassword">Contraseña</label>
                                                    @error('password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-check mb-3">
                                                    <input class="form-check-input" id="inputRememberAdmin" name="rememberMe" type="checkbox" value="1">
                                                    <label class="form-check-label" for="inputRememberAdmin">
                                                        Recordar sesión de administrador
                                                    </label>
                                                </div>

                                                <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                    <a class="small" href="{{ route('contact') }}">¿Problemas de acceso?</a>
                                                    <button class="custom-btn btn-primary-custom" type="submit">
                                                        <i class="bi bi-shield-lock me-2"></i>Acceder al Panel
                                                    </button>
                                                </div>
                                            </form>

                                            <div class="card-footer text-center py-3 border-0 bg-transparent">
                                                <div class="small">
                                                    <a href="{{ route('home') }}">
                                                        <i class="bi bi-arrow-left me-1"></i>Volver al sitio principal
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <footer class="py-5">
            <div class="container">
                <div class="footer-info text-center mt-4 pt-4 color-top">
                    <h3>Datos del Estudiante</h3>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Nombre y Apellido:</strong></p>
                            <p class="mb-0">Evelyn Mathews</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Fecha de Nacimiento:</strong></p>
                            <p class="mb-0">03/10/1995</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Correo Electrónico:</strong></p>
                            <p class="mb-0">evelyn.r.mathews@gmail.com</p>
                        </div>
                    </div>
                </div>

                <p class="m-0 text-center mt-4">&copy; 2025 Barcino Atelier - Joyería Artesanal Barcelona</p>
            </div>
        </footer>
    </div>
@endsection
