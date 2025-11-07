@extends('layouts.auth')

@section('title', 'Iniciar Sesión — Barcino Atelier')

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
                                                <h1 class="custom-h1 text-center font-weight-light my-4">Iniciar Sesión
                                                </h1>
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

                                            <form method="POST" action="{{ route('login.attempt') }}">
                                                @csrf
                                                <div class="form-floating mb-3">
                                                    <input class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email" type="email"
                                                        placeholder="nombre@ejemplo.com" value="{{ old('email') }}" required>
                                                    <label for="inputEmail">Correo electrónico</label>
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="form-floating mb-3">
                                                    <input class="form-control @error('password') is-invalid @enderror" id="inputPassword" name="password" type="password"
                                                        placeholder="Contraseña" required>
                                                    <label for="inputPassword">Contraseña</label>
                                                    @error('password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="form-check mb-3">
                                                    <input class="form-check-input" id="inputRememberPassword" name="rememberMe"
                                                        type="checkbox" value="1">
                                                    <label class="form-check-label" for="inputRememberPassword">Recordar
                                                        contraseña</label>
                                                </div>
                                                <div
                                                    class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                    <a class="small" href="{{ route('contact') }}">¿Olvidaste tu contraseña?</a>
                                                    <button class="custom-btn btn-primary-custom"
                                                        type="submit">Ingresar</button>
                                                </div>
                                                <div class="divider my-4">
                                                    <span>O</span>
                                                </div>
                                                <div class="d-grid">
                                                    <a href="https://accounts.google.com/ServiceLogin?service=accountsettings&continue=https://myaccount.google.com/"
                                                        class="custom-btn btn-light-custom">
                                                        <i class="bi bi-google me-2"></i> Ingresar con Google
                                                    </a>
                                                </div>
                                            </form>
                                            <div class="card-footer text-center py-3 border-0 bg-transparent">
                                                <div class="small">¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate
                                                        aquí</a></div>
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
                    <h3>Datos Del Estudiante</h3>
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

                <p class="m-0 text-center mt-4">© 2025 Barcino Atelier - Joyería Artesanal Barcelona</p>
            </div>
        </footer>
    </div>
@endsection
