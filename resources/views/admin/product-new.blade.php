@extends('layouts.admin')

@section('title', 'Nuevo Producto — Admin')

@section('active-products', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Productos</a></li>
          <li class="breadcrumb-item active" aria-current="page">Nuevo Producto</li>
        </ol>
      </nav>

      <!-- Encabezado -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Crear Nuevo Producto</h1>
          <p class="text-muted mb-0">Complete la información para agregar un nuevo producto al catálogo</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.products.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver a Productos
          </a>
        </div>
      </div>

      <!-- Mensajes de notificación superior -->
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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

      <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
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
                    <label class="form-label">Nombre del Producto *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Ej: Collar Mediterráneo" required>
                    @error('name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">SKU *</label>
                    <input type="text" class="form-control @error('sku') is-invalid @enderror" name="sku" value="{{ old('sku') }}" placeholder="BA-XXX-000" required>
                    @error('sku')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Código único del producto</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Categoría *</label>
                    <select class="form-select @error('category_id') is-invalid @enderror" name="category_id" required>
                      <option value="" selected>Seleccionar categoría...</option>
                      @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                      @endforeach
                    </select>
                    @error('category_id')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Estado Inicial *</label>
                    <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                      <option value="">Seleccionar estado...</option>
                      <option value="Borrador" {{ old('status') == 'Borrador' ? 'selected' : '' }}>Borrador</option>
                      <option value="Activo" {{ old('status', 'Activo') == 'Activo' ? 'selected' : '' }}>Activo</option>
                      <option value="Inactivo" {{ old('status') == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                    @error('status')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Descripción Corta *</label>
                    <textarea class="form-control @error('short_description') is-invalid @enderror" name="short_description" rows="2"
                      placeholder="Descripción breve que aparecerá en listados..." required>{{ old('short_description') }}</textarea>
                    @error('short_description')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Descripción Completa *</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="4"
                      placeholder="Descripción detallada del producto, materiales, inspiración, etc..." required>{{ old('description') }}</textarea>
                    @error('description')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <!-- Imágenes -->
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Imágenes del Producto</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="mb-3">
                  <label for="primary_image" class="form-label">Imagen Principal *</label>
                  <input type="file" class="form-control @error('primary_image') is-invalid @enderror" id="primary_image" name="primary_image" accept="image/*" required>
                  @error('primary_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  <small class="text-muted">Formatos: JPG, PNG, WEBP. Tamaño máximo: 2MB</small>
                </div>
                <div class="mb-3">
                  <label class="form-label">Otras Imágenes</label>
                  <div class="mb-2">
                    <label for="additional_image_0" class="form-label small">Imagen Secundaria 1</label>
                    <input type="file" class="form-control" id="additional_image_0" name="additional_images[]" accept="image/*">
                  </div>
                  <div class="mb-2">
                    <label for="additional_image_1" class="form-label small">Imagen Secundaria 2</label>
                    <input type="file" class="form-control" id="additional_image_1" name="additional_images[]" accept="image/*">
                  </div>
                  <small class="text-muted">Formatos: JPG, PNG, WEBP. Tamaño máximo: 2MB por imagen</small>
                </div>
              </div>
            </div>

            <!-- Especificaciones técnicas -->
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Especificaciones Técnicas</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Peso (gramos)</label>
                    <input type="number" class="form-control" placeholder="0" step="0.1" min="0">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Material Principal *</label>
                    <select class="form-select">
                      <option value="">Seleccionar material...</option>
                      <option>Plata 925</option>
                      <option>Oro 18k</option>
                      <option>Bronce</option>
                      <option>Acero inoxidable</option>
                      <option>Latón</option>
                      <option>Cobre</option>
                      <option>Mixto</option>
                    </select>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Largo (cm)</label>
                    <input type="number" class="form-control" placeholder="0" step="0.1" min="0">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Ancho (cm)</label>
                    <input type="number" class="form-control" placeholder="0" step="0.1" min="0">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Alto/Grosor (cm)</label>
                    <input type="number" class="form-control" placeholder="0" step="0.1" min="0">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Acabado</label>
                    <select class="form-select">
                      <option value="">Seleccionar acabado...</option>
                      <option>Pulido brillante</option>
                      <option>Mate</option>
                      <option>Envejecido</option>
                      <option>Texturizado</option>
                      <option>Satinado</option>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Origen</label>
                    <input type="text" class="form-control" placeholder="Ej: Artesanal, Barcelona">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Garantía (años)</label>
                    <select class="form-select">
                      <option value="">Sin garantía especificada</option>
                      <option>1</option>
                      <option>2</option>
                      <option>3</option>
                      <option>5</option>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Color Principal</label>
                    <select class="form-select">
                      <option value="">Seleccionar color...</option>
                      <option>Plateado</option>
                      <option>Dorado</option>
                      <option>Rosado</option>
                      <option>Negro</option>
                      <option>Blanco</option>
                      <option>Azul</option>
                      <option>Verde</option>
                      <option>Multicolor</option>
                    </select>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Cuidados Especiales</label>
                    <textarea class="form-control" rows="2"
                      placeholder="Instrucciones de cuidado y mantenimiento..."></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Sidebar -->
          <div class="col-lg-4">
            <!-- Precio e inventario -->
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Precio e Inventario</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="mb-3">
                  <label class="form-label">Precio de Venta (€) *</label>
                  <input type="number" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price') }}" placeholder="0.00" step="0.01" min="0" required>
                  @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="mb-3">
                  <label class="form-label">Precio de Costo (€)</label>
                  <input type="number" class="form-control @error('cost_price') is-invalid @enderror" name="cost_price" value="{{ old('cost_price') }}" placeholder="0.00" step="0.01" min="0">
                  @error('cost_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  <small class="text-muted">Opcional, para cálculo de ganancias</small>
                </div>
                <div class="mb-3">
                  <label class="form-label">Stock Inicial *</label>
                  <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" name="stock_quantity" value="{{ old('stock_quantity') }}" placeholder="0" min="0" required>
                  @error('stock_quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="mb-3">
                  <label class="form-label">Stock Mínimo *</label>
                  <input type="number" class="form-control @error('min_stock') is-invalid @enderror" name="min_stock" value="{{ old('min_stock') }}" placeholder="5" min="0" required>
                  @error('min_stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  <small class="text-muted">Aviso cuando el stock baje de este número</small>
                </div>
                <div class="mb-3">
                  <label class="form-label">Descuento Inicial (%)</label>
                  <input type="number" class="form-control" placeholder="0" min="0" max="100">
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="trackStock" checked>
                    <label class="form-check-label" for="trackStock">
                      Controlar inventario automáticamente
                    </label>
                  </div>
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="allowBackorder">
                    <label class="form-check-label" for="allowBackorder">
                      Permitir pedidos sin stock
                    </label>
                  </div>
                </div>
              </div>
            </div>

            <!-- SEO y visibilidad -->
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">SEO y Visibilidad</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="mb-3">
                  <label class="form-label">Meta Título</label>
                  <input type="text" class="form-control" name="meta_title"
                    placeholder="Título para motores de búsqueda">
                  <small class="text-muted">Máximo 60 caracteres</small>
                </div>
                <div class="mb-3">
                  <label class="form-label">Meta Descripción</label>
                  <textarea class="form-control" name="meta_description" rows="3"
                    placeholder="Descripción para motores de búsqueda..."></textarea>
                  <small class="text-muted">Máximo 160 caracteres</small>
                </div>
                <div class="mb-3">
                  <label class="form-label">Palabras Clave</label>
                  <input type="text" class="form-control" placeholder="joyería, collar, plata, artesanal">
                  <small class="text-muted">Separar con comas</small>
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="featured">
                    <label class="form-check-label" for="featured">
                      Producto destacado
                    </label>
                  </div>
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="visible" checked>
                    <label class="form-check-label" for="visible">
                      Visible en catálogo público
                    </label>
                  </div>
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="newProduct" checked>
                    <label class="form-check-label" for="newProduct">
                      Marcar como "Nuevo"
                    </label>
                  </div>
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
                    <i class="bi bi-check-lg me-1"></i>Crear Producto
                  </button>
                  <a href="{{ route('admin.products.index') }}" class="btn btn-light-custom">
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

  <x-footer />
@endsection
