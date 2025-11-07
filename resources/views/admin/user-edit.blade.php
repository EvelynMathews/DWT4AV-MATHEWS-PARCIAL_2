@extends('layouts.admin')

@section('title', 'Editar Usuario — Admin')

@section('active-users', 'active')

@section('content')

    <div class="container">

      <!-- Breadcrumb -->
      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['url' => route('admin.users.index'), 'label' => 'Usuarios'],
        ['label' => 'Editar Usuario', 'active' => true]
      ]" />

      <!-- Encabezado -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Editar {{ $user->first_name }} {{ $user->last_name }}</h1>
          <p class="text-muted mb-0">Modificar la información del usuario</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-eye me-1"></i>Ver usuario
          </a>
          <a href="{{ route('admin.users.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver
          </a>
        </div>
      </div>

      <!-- Mensajes de notificación superior -->
      <div id="userEditMessage" class="mb-4"></div>

      <form id="userEditForm" action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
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
                    <input type="text" class="form-control" name="first_name" value="{{ $user->first_name }}">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Apellido *</label>
                    <input type="text" class="form-control" name="last_name" value="{{ $user->last_name }}">
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" class="form-control" name="email" value="{{ $user->email }}">
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="phone" value="{{ $user->phone }}">
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Fecha de Nacimiento</label>
                    <input type="date" class="form-control" name="date_of_birth" value="{{ $user->date_of_birth }}">
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Nueva Contraseña</label>
                    <input type="password" class="form-control" id="editUserPassword" name="password"
                      placeholder="Dejar vacío para mantener la actual">
                    <small class="text-muted">Solo completar si deseas cambiar la contraseña</small>
                    <div class="invalid-feedback">
                      La contraseña debe tener al menos 8 caracteres
                    </div>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Confirmar Nueva Contraseña</label>
                    <input type="password" class="form-control" id="confirmEditUserPassword" name="password_confirmation"
                      placeholder="Repetir nueva contraseña">
                    <div class="invalid-feedback">
                      Las contraseñas no coinciden
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Sidebar -->
          <div class="col-lg-4">
            <!-- Configuración de cuenta -->
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Configuración de Cuenta</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="mb-3">
                  <label class="form-label">Rol *</label>
                  <select class="form-select" name="role" required>
                    <option value="" disabled {{ $user->role ? '' : 'selected' }}>Seleccionar rol...</option>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrador</option>
                    <option value="editor" {{ $user->role === 'editor' ? 'selected' : '' }}>Editor</option>
                    <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>Cliente</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Estado *</label>
                  <select class="form-select" name="status" required>
                    <option value="" disabled {{ $user->status ? '' : 'selected' }}>Seleccionar estado...</option>
                    <option value="Activo" {{ $user->status === 'Activo' ? 'selected' : '' }}>Activo</option>
                    <option value="Inactivo" {{ $user->status === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                    <option value="Suspendido" {{ $user->status === 'Suspendido' ? 'selected' : '' }}>Suspendido</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Tipo de Usuario</label>
                  <input type="text" class="form-control" name="user_type" value="{{ $user->user_type }}">
                </div>
              </div>
            </div>

            <!-- Estadísticas rápidas -->
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Estadísticas Actuales</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="mb-3">
                  <label class="form-label fw-semibold">Fecha de Registro</label>
                  <p class="mb-0">{{ $user->created_at->format('d M Y') }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold">Última Actualización</label>
                  <p class="mb-0">{{ $user->updated_at->format('d M Y') }}</p>
                </div>
              </div>
            </div>

            <!-- Acciones -->
            <div class="dashboard-card">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Acciones</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="d-grid gap-2">
                  <button type="submit" class="custom-btn btn-primary-custom">
                    <i class="bi bi-check-lg me-1"></i>Guardar Cambios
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
  

@endsection
