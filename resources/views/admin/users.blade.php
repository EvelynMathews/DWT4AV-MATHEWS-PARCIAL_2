@extends('layouts.admin')

@section('title', 'Usuarios — Admin')

@section('active-users', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <!-- Breadcrumb -->
      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['label' => 'Usuarios', 'active' => true]
      ]" />

      <!-- Encabezado + acciones -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Usuarios</h1>
          <p class="text-muted mb-0">Gestiona tu base de usuarios: crear, editar, eliminar y ver detalles</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.users.create') }}" class="custom-btn btn-primary-custom btn-small">
            <i class="bi bi-plus-lg me-1"></i>Nuevo usuario
          </a>
        </div>
      </div>

      <!-- Mensajes de notificación -->
      <div id="userDeleteMessage" class="mb-4"></div>

      <!-- Filtros -->
      <div class="dashboard-card mb-4">
        <div class="dashboard-card-header flex-wrap">
          <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-funnel"></i>
              <span class="small text-muted">Estado: Todos</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('admin.users.index') }}" id="searchFormUsers">
              <div class="input-group input-group-sm">
                <input
                  class="form-control"
                  type="search"
                  name="search"
                  id="searchInput"
                  value="{{ request('search') }}"
                  placeholder="Buscar usuario, email…">
                <button type="submit" class="input-group-text bg-transparent" style="cursor: pointer; border: none;">
                  <i class="bi bi-search"></i>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Tabla -->
      <div class="dashboard-card">
        <div class="dashboard-card-header">
          <h2 class="custom-h2">Listado de Usuarios</h2>
        </div>

        <div class="dashboard-card-body table-container">
          <div class="table-responsive">
            <table class="table table-hover mb-0 product-table">
              <thead>
                <tr>
                  <th>Usuario</th>
                  <th class="mobile-hidden">Email</th>
                  <th class="mobile-hidden">Rol</th>
                  <th class="mobile-hidden">Tipo</th>
                  <th class="mobile-hidden">Fecha Registro</th>
                  <th class="mobile-hidden">Estado</th>
                  <th class="actions-cell">Acciones</th>
                </tr>
              </thead>
              <tbody>
                @forelse($users as $user)
                <tr>
                  <td>
                    <div class="d-flex flex-column">
                      <span class="fw-semibold">{{ $user->first_name }} {{ $user->last_name }}</span>
                      <small class="text-muted">{{ $user->user_type ?? 'Cliente' }}</small>
                    </div>
                  </td>
                  <td class="mobile-hidden">{{ $user->email }}</td>
                  <td class="mobile-hidden">
                    <span class="badge badge-custom-{{ $user->role === 'admin' ? 'primary' : 'secondary' }}">
                      {{ ucfirst($user->role) }}
                    </span>
                  </td>
                  <td class="mobile-hidden">{{ $user->user_type ?? 'Cliente' }}</td>
                  <td class="mobile-hidden">{{ $user->created_at->format('d M Y') }}</td>
                  <td class="mobile-hidden">
                    <x-admin.status-badge :status="$user->status" />
                  </td>
                  <td class="actions-cell">
                    <div class="btn-group btn-group-sm">
                      <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-light-custom" title="Ver usuario"><i
                          class="bi bi-eye"></i></a>
                      <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-light-custom" title="Editar usuario"><i
                          class="bi bi-pencil"></i></a>
                      @if(auth()->check() && auth()->user()->role === 'admin')
                      <button class="btn btn-light-custom btn-delete-user" data-user-id="{{ $user->id }}" data-bs-toggle="modal" data-bs-target="#modalDeleteUser"
                        title="Eliminar usuario"><i class="bi bi-trash3"></i></button>
                      @elseif(!auth()->check())
                      <button class="btn btn-light-custom btn-delete-user" data-user-id="{{ $user->id }}" data-bs-toggle="modal" data-bs-target="#modalDeleteUser"
                        title="Eliminar usuario"><i class="bi bi-trash3"></i></button>
                      @endif
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center py-4">
                    <p class="text-muted mb-0">No hay usuarios registrados</p>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Paginación -->
      <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center gap-3 mt-3 mb-3">
        <p class="text-muted small mb-0">Mostrando 1-8 de 8 usuarios</p>
        <nav aria-label="Paginación de usuarios">
          <ul class="custom-pagination">
            <li class="page-item disabled"><a class="page-link">Anterior</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item disabled"><a class="page-link">Siguiente</a></li>
          </ul>
        </nav>
      </div>

      <form id="deleteUserForm" method="POST" class="d-none">
        @csrf
        @method('DELETE')
      </form>

      <x-admin.modal-confirm
        id="modalDeleteUser"
        title="Eliminar usuario"
        message="¿Seguro que querés eliminar este usuario?"
        warning="Esta acción eliminará el usuario y <strong>mantendrá el historial de compras</strong> por motivos de auditoría."
      />

    </div>
  </main>

  <x-footer />

  <script src="{{ asset('js/admin-search.js') }}"></script>
@endsection
