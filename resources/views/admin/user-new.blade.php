@extends('layouts.admin')

@section('title', 'Nuevo Usuario — Admin')

@section('active-users', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Usuarios</a></li>
          <li class="breadcrumb-item active" aria-current="page">Nuevo Usuario</li>
        </ol>
      </nav>

      <!-- Encabezado -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Crear Nuevo Usuario</h1>
          <p class="text-muted mb-0">Registra un nuevo usuario en el sistema</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.users.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver a usuarios
          </a>
        </div>
      </div>

      <!-- Mensajes de notificación superior -->
      <div id="userCreateMessage" class="mb-4"></div>

      <form id="userCreateForm" action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="row">
          <!-- Información personal -->
          <div class="col-lg-8">
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Información Personal</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="first_name" class="form-control" placeholder="Ej: María" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Apellido *</label>
                    <input type="text" name="last_name" class="form-control" placeholder="Ej: García López" required>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" placeholder="usuario@email.com" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="phone" class="form-control" placeholder="+34 600 000 000">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Rol *</label>
                    <select name="role" class="form-select" required>
                      <option value="">Seleccionar rol...</option>
                      <option value="admin">Administrador</option>
                      <option value="editor">Editor</option>
                      <option value="customer">Cliente</option>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Contraseña *</label>
                    <input type="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required minlength="6">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Confirmar Contraseña *</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Repetir contraseña" required>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Estado *</label>
                    <select name="status" class="form-select" required>
                      <option value="">Seleccionar estado...</option>
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                      <option value="Suspendido">Suspendido</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Sidebar -->
          <div class="col-lg-4">
            <!-- Acciones -->
            <div class="dashboard-card">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Acciones</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="d-grid gap-2">
                  <button type="submit" class="custom-btn btn-primary-custom">
                    <i class="bi bi-check-lg me-1"></i>Crear Usuario
                  </button>
                  <a href="{{ route('admin.users.index') }}" class="btn btn-light-custom">
                    <i class="bi bi-x-lg me-1"></i>Cancelar
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>


    </div>
  </main>

  <!-- FOOTER -->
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
    </div>
  </footer>

  <!-- Bootstrap JS -->
@endsection
