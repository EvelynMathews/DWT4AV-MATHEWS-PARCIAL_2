@extends('layouts.admin')

@section('title', 'Nueva Categoría — Admin')

@section('active-categories', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Categorías</a></li>
          <li class="breadcrumb-item active" aria-current="page">Nueva Categoría</li>
        </ol>
      </nav>

      <!-- Encabezado -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Crear Nueva Categoría</h1>
          <p class="text-muted mb-0">Agregá una nueva categoría para organizar tu catálogo</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.categories.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver a categorías
          </a>
        </div>
      </div>

      <!-- Mensajes de notificación superior -->
      <div id="categoryCreateMessage" class="mb-4"></div>

      <form id="categoryCreateForm" action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <!-- Información principal -->
          <div class="col-lg-8">
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Información Básica</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="row">
                  <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre de la Categoría *</label>
                    <input type="text" name="name" class="form-control" placeholder="Ej: Collares, Brazaletes, Aros..." required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Código *</label>
                    <input type="text" name="code" class="form-control" placeholder="Ej: COL, BRA, ARO..." required>
                    <small class="text-muted">Código único para identificar la categoría</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Slug *</label>
                    <input type="text" name="slug" class="form-control" placeholder="Ej: collares, brazaletes, aros..." required>
                    <small class="text-muted">URL amigable para la categoría</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Estado *</label>
                    <select name="status" class="form-select" required>
                      <option value="">Seleccionar estado...</option>
                      <option value="Activa">Activa</option>
                      <option value="Inactiva">Inactiva</option>
                    </select>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Describe brevemente esta categoría de productos..."></textarea>
                  </div>
                  <div class="col-md-12 mb-3">
                    <label class="form-label">Orden de Visualización</label>
                    <input type="number" name="display_order" class="form-control" placeholder="1" min="0">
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
                <div class="mb-3">
                  <label for="categoryImage" class="form-label">Subir imagen de la categoría</label>
                  <input type="file" id="categoryImage" accept="image/*" class="form-control" name="image">
                  <small class="text-muted">Formato recomendado: WEBP. Tamaño máximo: 2MB</small>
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
                    <i class="bi bi-check-lg me-1"></i>Crear Categoría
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
