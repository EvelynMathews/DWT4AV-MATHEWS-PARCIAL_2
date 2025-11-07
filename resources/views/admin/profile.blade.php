@extends('layouts.admin')

@section('title', 'Mi Perfil — Admin')

@section('content')
<main>
    <section class="parallax-section py-5">
      <div class="container">
        <h1 class="custom-h1 text-center mb-5">Perfil de Administrador</h1>

        <!-- Mensajes de notificación -->
        <div id="adminProfileMessage" class="mb-4">
          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>{{ session('success') }}</strong>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif
          @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Error:</strong>
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif
        </div>

        <!-- Estadísticas de administración -->
        <div class="row mb-4">
          <div class="col-12">
            <div class="card card-bg shadow-sm">
              <div class="card-body">
                <h2 class="custom-h2 mb-4">Estadísticas de Administración</h2>
                <div class="row">
                  <div class="col-md-3 text-center mb-3">
                    <div class="kpi-card">
                      <div class="kpi-title">Productos Gestionados</div>
                      <div class="kpi-value">{{ $totalProducts }}</div>
                      <div class="kpi-trend trend-neutral">
                        <i class="bi bi-box"></i> Total en sistema
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 text-center mb-3">
                    <div class="kpi-card">
                      <div class="kpi-title">Usuarios Registrados</div>
                      <div class="kpi-value">{{ $totalUsers }}</div>
                      <div class="kpi-trend trend-neutral">
                        <i class="bi bi-people"></i> Clientes activos
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 text-center mb-3">
                    <div class="kpi-card">
                      <div class="kpi-title">Pedidos Procesados</div>
                      <div class="kpi-value">{{ $totalOrders }}</div>
                      <div class="kpi-trend trend-neutral">
                        <i class="bi bi-cart-check"></i> Total histórico
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 text-center mb-3">
                    <div class="kpi-card">
                      <div class="kpi-title">Último Acceso</div>
                      <div class="kpi-value">{{ $lastAccess->format('d/m/Y') }}</div>
                      <div class="kpi-trend trend-neutral">
                        <i class="bi bi-clock"></i> {{ $lastAccess->format('H:i') }}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <!-- Card de información personal -->
          <div class="col-md-6 mb-4">
            <div class="card card-bg shadow-sm">
              <div class="card-body">
                <h2 class="custom-h2 mb-3">Información Personal</h2>
                <form action="{{ route('admin.profile.update') }}" method="POST" id="profileForm">
                  @csrf
                  <div class="mb-3">
                    <label for="first_name" class="form-label">Nombre</label>
                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                    @error('first_name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="last_name" class="form-label">Apellido</label>
                    <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                    @error('last_name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="phone" class="form-label">Teléfono</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="adminRol" class="form-label">Rol</label>
                    <input type="text" class="form-control" id="adminRol" value="{{ ucfirst($user->role) }}" readonly>
                  </div>
                  <div class="mb-3">
                    <label for="adminFechaCreacion" class="form-label">Cuenta creada</label>
                    <input type="text" class="form-control" id="adminFechaCreacion" value="{{ $user->created_at->format('d/m/Y') }}" readonly>
                  </div>

                  <button type="submit" class="custom-btn btn-primary-custom">
                    <i class="bi bi-save me-2"></i>Guardar Cambios
                  </button>
                </form>
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="card card-bg shadow-sm">
              <div class="card-body">
                <h2 class="custom-h2 mb-3">Cambiar Contraseña</h2>
                <form action="{{ route('admin.profile.password') }}" method="POST" id="changePasswordForm">
                  @csrf
                  <div class="mb-3">
                    <label for="current_password" class="form-label">Contraseña Actual</label>
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password"
                      placeholder="Ingrese su contraseña actual" required>
                    @error('current_password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="password" class="form-label">Nueva Contraseña</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                      placeholder="Ingrese la nueva contraseña" required minlength="6">
                    <div class="form-text">La contraseña debe tener al menos 6 caracteres</div>
                    @error('password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirmar Nueva Contraseña</label>
                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation"
                      placeholder="Confirme la nueva contraseña" required>
                    @error('password_confirmation')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="d-grid gap-2">
                    <button type="submit" class="custom-btn btn-primary-custom">
                      <i class="bi bi-key me-2"></i>Cambiar Contraseña
                    </button>
                  </div>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <x-footer />
@endsection
