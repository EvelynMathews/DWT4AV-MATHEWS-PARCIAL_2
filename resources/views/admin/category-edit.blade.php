@extends('layouts.admin')

@section('title', 'Editar Categoría — Admin')

@section('active-categories', 'active')

@section('content')
<main class="py-4">
    <div class="container">
      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['url' => route('admin.categories.index'), 'label' => 'Categorías'],
        ['label' => 'Editar Categoría', 'active' => true]
      ]" />

      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Editar {{ $category->name }}</h1>
          <p class="text-muted mb-0">Modificar la información de la categoría</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-eye me-1"></i>Ver categoría
          </a>
          <a href="{{ route('admin.categories.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver
          </a>
        </div>
      </div>

      <!-- Mensajes de notificación superior -->
      <div id="categoryEditMessage" class="mb-4"></div>

      <form id="categoryEditForm" action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
          <div class="col-lg-8">
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Información Básica</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="row">
                  <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre de la Categoría *</label>
                    <input type="text" class="form-control" name="name" value="{{ $category->name }}" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Código *</label>
                    <input type="text" class="form-control" name="code" value="{{ $category->code }}" required>
                    <small class="text-muted">Código único para identificar la categoría</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Slug *</label>
                    <input type="text" class="form-control" name="slug" value="{{ $category->slug }}" required>
                    <small class="text-muted">URL amigable para la categoría</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Estado *</label>
                    <select class="form-select" name="status" required>
                      <option value="">Seleccionar estado</option>
                      <option value="Activa" {{ $category->status === 'Activa' ? 'selected' : '' }}>Activa</option>
                      <option value="Inactiva" {{ $category->status === 'Inactiva' ? 'selected' : '' }}>Inactiva</option>
                    </select>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-control" name="description" rows="4">{{ $category->description }}</textarea>
                  </div>
                  <div class="col-md-12 mb-3">
                    <label class="form-label">Orden de Visualización</label>
                    <input type="number" class="form-control" name="display_order" value="{{ $category->display_order }}" min="0">
                    <small class="text-muted">Orden en que aparecerá en el catálogo</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Imagen de la Categoría</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="mb-4">
                  <h3 class="mb-3">Imagen actual</h3>
                  <div class="text-center">
                    @if($category->image_url)
                    <img src="{{ asset('storage/' . $category->image_url) }}"
                      alt="Imagen representativa de la categoría {{ $category->name }}"
                      class="img-fluid rounded mb-2" width="150">
                    <div class="d-flex justify-content-center gap-2 mb-2">
                      <button type="button" class="custom-btn btn-danger-custom btn-sm btn-delete-category-image"
                        data-category-id="{{ $category->id }}"
                        data-bs-toggle="modal"
                        data-bs-target="#modalDeleteCategoryImage">
                        <i class="bi bi-trash3"></i> Eliminar imagen
                      </button>
                    </div>
                    @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-2" style="height: 150px; width: 150px; margin: 0 auto;">
                      <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                    </div>
                    <p class="text-muted small">No hay imagen disponible</p>
                    @endif
                  </div>
                  <div class="mt-3">
                    <label for="categoryImageInput" class="form-label">{{ $category->image_url ? 'Reemplazar imagen' : 'Subir imagen' }}</label>
                    <input type="file" id="categoryImageInput" accept="image/*" class="form-control" name="image">
                    <small class="text-muted">Formato recomendado: WEBP. Tamaño máximo: 2MB</small>
                  </div>
                </div>
              </div>
            </div>
          </div>


          <div class="col-lg-4">
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">SEO y Visibilidad</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="mb-3">
                  <label class="form-label">Meta Título</label>
                  <input type="text" class="form-control" value="{{ $category->meta_title ?? '' }}" name="meta_title">
                </div>
                <div class="mb-3">
                  <label class="form-label">Meta Descripción</label>
                  <textarea class="form-control" name="meta_description"
                    rows="3">{{ $category->meta_description ?? '' }}</textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Palabras Clave</label>
                  <input type="text" class="form-control" value="{{ $category->meta_keywords ?? '' }}" name="meta_keywords">
                  <small class="text-muted">Separar con comas</small>
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="showInMenu" name="show_in_menu" {{ ($category->show_in_menu ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="showInMenu">
                      Mostrar en menú principal
                    </label>
                  </div>
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="featured" name="is_featured" {{ ($category->is_featured ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="featured">
                      Categoría destacada
                    </label>
                  </div>
                </div>
              </div>
            </div>


            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Estadísticas Actuales</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="mb-3">
                  <label class="form-label fw-semibold">Productos Totales</label>
                  <p class="mb-0">
                    <span class="badge badge-custom-primary">{{ $category->products_count }} productos</span>
                  </p>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold">Productos Activos</label>
                  <p class="mb-0">
                    <span class="badge badge-custom-success">{{ $category->active_products_count ?? 0 }} productos</span>
                  </p>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold">Slug</label>
                  <p class="mb-0">{{ $category->slug }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold">Última Actualización</label>
                  <p class="mb-0">{{ $category->updated_at->diffForHumans() }}</p>
                </div>
              </div>
            </div>

            <div class="dashboard-card">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Acciones</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="d-grid gap-2">
                  <button type="submit" class="custom-btn btn-primary-custom">
                    <i class="bi bi-check-lg me-1"></i>Guardar Cambios
                  </button>
                  <a href="{{ route('admin.categories.index') }}" class="btn btn-light-custom">
                    <i class="bi bi-x-lg me-1"></i>Cancelar
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>

      <div class="modal fade" id="modalDeleteCategoryImage" tabindex="-1" aria-labelledby="modalDeleteCategoryImageLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content card-bg">
            <div class="modal-header border-0">
              <h3 class="modal-title" id="modalDeleteCategoryImageLabel">Eliminar imagen de categoría</h3>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <p>¿Seguro que querés eliminar la imagen de esta categoría? Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer border-0">
              <button class="btn btn-light-custom" data-bs-dismiss="modal">Cancelar</button>
              <button class="custom-btn btn-secondary-custom" id="confirmModalDeleteCategoryImage">Eliminar</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <x-footer />
@endsection
