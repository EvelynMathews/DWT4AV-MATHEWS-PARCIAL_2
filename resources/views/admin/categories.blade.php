@extends('layouts.admin')

@section('title', 'Categorías — Admin')

@section('active-categories', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <!-- Breadcrumb -->
      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['label' => 'Categorías', 'active' => true]
      ]" />

      <!-- Encabezado + acciones -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Categorías</h1>
          <p class="text-muted mb-0">Organiza tu catálogo: crear, editar, eliminar y ver categorías</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.categories.create') }}" class="custom-btn btn-primary-custom btn-small">
            <i class="bi bi-plus-lg me-1"></i>Nueva categoría
          </a>
        </div>
      </div>

      <!-- Mensajes de notificación -->
      <div id="categoryDeleteMessage" class="mb-4"></div>

      <!-- Filtros -->
      <div class="dashboard-card mb-4">
        <div class="dashboard-card-header flex-wrap">
          <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-funnel"></i>
              <span class="small text-muted">Estado: Todas</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('admin.categories.index') }}" id="searchFormCategories">
              <div class="input-group input-group-sm">
                <input
                  class="form-control"
                  type="search"
                  name="search"
                  id="searchInput"
                  value="{{ request('search') }}"
                  placeholder="Buscar categoría…">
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
          <h2 class="custom-h2">Listado de Categorías</h2>
        </div>

        <div class="dashboard-card-body table-container">
          <div class="table-responsive">
            <table class="table table-hover mb-0 product-table">
              <thead>
                <tr>
                  <th>Categoría</th>
                  <th class="mobile-hidden">Descripción</th>
                  <th class="mobile-hidden">Productos</th>
                  <th class="mobile-hidden">Fecha Creación</th>
                  <th class="mobile-hidden">Estado</th>
                  <th class="actions-cell">Acciones</th>
                </tr>
              </thead>
              <tbody>
                @forelse($categories as $category)
                <tr>
                  <td>
                    <div class="d-flex flex-column">
                      <span class="fw-semibold">{{ $category->name }}</span>
                      <small class="text-muted">{{ $category->code }}</small>
                    </div>
                  </td>
                  <td class="mobile-hidden">{{ Str::limit($category->description, 80) }}</td>
                  <td class="mobile-hidden">
                    <span class="badge badge-custom-primary">{{ $category->products_count }} productos</span>
                  </td>
                  <td class="mobile-hidden">{{ $category->created_at->format('d M Y') }}</td>
                  <td class="mobile-hidden">
                    <x-admin.status-badge :status="$category->status" />
                  </td>
                  <td class="actions-cell">
                    <div class="btn-group btn-group-sm">
                      <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-light-custom" title="Ver categoría"><i
                          class="bi bi-eye"></i></a>
                      <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-light-custom" title="Editar categoría"><i
                          class="bi bi-pencil"></i></a>
                      <button class="btn btn-light-custom btn-delete-category" data-category-id="{{ $category->id }}" data-bs-toggle="modal" data-bs-target="#modalDeleteCategory"
                        title="Eliminar categoría"><i class="bi bi-trash3"></i></button>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center py-4">
                    <p class="text-muted mb-0">No hay categorías disponibles</p>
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
        <p class="text-muted small mb-0">Mostrando 1-5 de 5 categorías</p>
        <nav>
          <ul class="custom-pagination">
            <li class="page-item disabled"><a class="page-link">Anterior</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item disabled"><a class="page-link">Siguiente</a></li>
          </ul>
        </nav>
      </div>

      <form id="deleteCategoryForm" method="POST" class="d-none">
        @csrf
        @method('DELETE')
      </form>

      <x-admin.modal-confirm
        id="modalDeleteCategory"
        title="Eliminar categoría"
        message="¿Seguro que querés eliminar esta categoría?"
        warning="Esta acción eliminará la categoría y <strong>desasignará todos los productos</strong> asociados. Los productos no serán eliminados."
      />

    </div>
  </main>

  <x-footer />

  <script src="{{ asset('js/admin-search.js') }}"></script>
@endsection
