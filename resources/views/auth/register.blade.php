@extends('layouts.auth')

@section('title', 'Registro — Barcino Atelier')

@section('body-class', 'register-body')

@section('content')
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center register-container">
                        <div class="col-lg-10">
                            <div class="card shadow-sm border-0 register-card round-border card-bg">
                                <div class="row g-0">
                                    <div class="col-md-6 register-image-container">
                                        <div class="register-image"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card-body p-5">
                                            <div class="card-body card-bg border-0 pb-4">
                                                <h1 class="custom-h1 text-center font-weight-light my-4">Crear Cuenta
                                                </h1>
                                            </div>

                                            @if($errors->any())
                                                <div class="alert alert-danger">
                                                    <ul class="mb-0">
                                                        @foreach($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            <form method="POST" action="{{ route('register.store') }}">
                                                @csrf
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <div class="form-floating mb-3 mb-md-0">
                                                            <input class="form-control @error('first_name') is-invalid @enderror" id="inputFirstName" name="first_name" type="text"
                                                                placeholder="Ingresa tu nombre" value="{{ old('first_name') }}" required>
                                                            <label for="inputFirstName">Nombre</label>
                                                            @error('first_name')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-floating">
                                                            <input class="form-control @error('last_name') is-invalid @enderror" id="inputLastName" name="last_name" type="text"
                                                                placeholder="Ingresa tu apellido" value="{{ old('last_name') }}" required>
                                                            <label for="inputLastName">Apellido</label>
                                                            @error('last_name')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-floating mb-3">
                                                    <input class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email" type="email"
                                                        placeholder="nombre@ejemplo.com" value="{{ old('email') }}" required>
                                                    <label for="inputEmail">Correo electrónico</label>
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <div class="form-floating mb-3 mb-md-0">
                                                            <input class="form-control @error('password') is-invalid @enderror" id="inputPassword" name="password"
                                                                type="password" placeholder="Crea una contraseña" minlength="6"
                                                                required>
                                                            <label for="inputPassword">Contraseña</label>
                                                            <div class="form-text">Mínimo 6 caracteres</div>
                                                            @error('password')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-floating mb-3 mb-md-0">
                                                            <input class="form-control @error('password') is-invalid @enderror" id="inputPasswordConfirm" name="password_confirmation"
                                                                type="password" placeholder="Confirma tu contraseña"
                                                                required>
                                                            <label for="inputPasswordConfirm">Confirmar
                                                                Contraseña</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-check mb-3">
                                                    <input class="form-check-input" id="inputTerms" type="checkbox"
                                                        value="" required>
                                                    <label class="form-check-label" for="inputTerms">
                                                        Acepto los <a href="#" class="text-decoration-none">Términos y
                                                            Condiciones</a> y la <a href="#"
                                                            class="text-decoration-none">Política de Privacidad</a>
                                                    </label>
                                                </div>
                                                <div class="mt-4 mb-0">
                                                    <div class="d-grid">
                                                        <button class="custom-btn btn-primary-custom btn-block"
                                                            type="submit">Crear
                                                            Cuenta</button>
                                                    </div>
                                                </div>
                                                <div class="divider my-4">
                                                    <span>O</span>
                                                </div>
                                                <div class="d-grid">
                                                    <a href="https://accounts.google.com/ServiceLogin?service=accountsettings&continue=https://myaccount.google.com/"
                                                        class="custom-btn btn-light-custom">
                                                        <i class="bi bi-google me-2"></i> Registrarse con Google
                                                    </a>
                                                </div>
                                            </form>
                                            <div class="card-footer text-center py-3 border-0 bg-transparent">
                                                <div class="small">¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia
                                                        sesión aquí</a></div>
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
