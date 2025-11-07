@extends('layouts.admin')

@section('title', 'Editar Producto — Admin')

@section('active-products', 'active')

@section('content')

    <div class="container">

      <!-- Breadcrumb -->
      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['url' => route('admin.products.index'), 'label' => 'Productos'],
        ['label' => 'Editar Producto', 'active' => true]
      ]" />

      <!-- Encabezado -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Editar {{ $product->name }}</h1>
          <p class="text-muted mb-0">Modificar la información del producto</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-eye me-1"></i>Ver producto
          </a>
          <a href="{{ route('admin.products.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver
          </a>
        </div>
      </div>

      <!-- Mensajes de notificación superior -->
      <div id="productEditMessage" class="mb-4"></div>

      <form id="productEditForm" action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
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
                    <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">SKU *</label>
                    <input type="text" name="sku" class="form-control" value="{{ $product->sku }}" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Categoría *</label>
                    <select name="category_id" class="form-select" required>
                      <option value="">Seleccionar categoría...</option>
                      @foreach($categories ?? [] as $category)
                      <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                      </option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Estado *</label>
                    <select name="status" class="form-select" required>
                      <option value="" disabled {{ $product->status ? '' : 'selected' }}>Seleccionar estado...</option>
                      <option value="Activo" {{ $product->status == 'Activo' ? 'selected' : '' }}>Activo</option>
                      <option value="Inactivo" {{ $product->status == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                      <option value="Borrador" {{ $product->status == 'Borrador' ? 'selected' : '' }}>Borrador</option>
                      <option value="Agotado" {{ $product->status == 'Agotado' ? 'selected' : '' }}>Agotado</option>
                    </select>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Descripción Corta *</label>
                    <textarea name="short_description" class="form-control" rows="2" required>{{ $product->short_description }}</textarea>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label">Descripción *</label>
                    <textarea name="description" class="form-control" rows="4" required>{{ $product->description }}</textarea>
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
                @php
                  $primaryImage = $product->images->where('is_primary', true)->first();
                  $otherImages = $product->images->where('is_primary', false);
                @endphp

                <!-- Imagen principal -->
                <div class="mb-4">
                  <h3 class="mb-3">Imagen principal</h3>
                  <div class="text-center">
                    @if($primaryImage)
                      <img src="{{ asset('storage/' . $primaryImage->image_url) }}" alt="{{ $product->name }} - Imagen principal" class="img-fluid rounded mb-2 product-edit-image">
                    @else
                      <img src="{{ asset('storage/imgs/default.webp') }}" alt="{{ $product->name }} - Sin imagen" class="img-fluid rounded mb-2 product-edit-image">
                    @endif
                  </div>
                  @if($primaryImage)
                  <div class="mt-2">
                    <label for="primary_image" class="form-label small">Reemplazar imagen principal</label>
                    <input type="file" class="form-control form-control-sm" id="primary_image" name="primary_image" accept="image/*">
                  </div>
                  @endif
                </div>

                <!-- Otras imágenes -->
                <div class="mb-3">
                  <h3 class="mb-3">Otras Imágenes</h3>

                  @if($otherImages->count() > 0)
                  <div class="row mb-3">
                    @foreach($otherImages as $index => $image)
                    <div class="col-md-6 mb-3">
                      <div class="text-center">
                        <img src="{{ asset('storage/' . $image->image_url) }}" alt="{{ $image->alt_text ?? $product->name }}" class="img-fluid rounded mb-2 product-edit-image">
                        <div class="d-flex justify-content-center gap-2 mb-2">
                          <button type="button" class="custom-btn btn-danger-custom btn-sm btn-delete-image"
                            data-image-id="{{ $image->id }}"
                            data-image-name="imagen adicional {{ $index + 1 }}"
                            data-bs-toggle="modal"
                            data-bs-target="#modalDeleteImage">
                            <i class="bi bi-trash3"></i> Eliminar
                          </button>
                        </div>
                        <div>
                          <label for="replace_image_{{ $image->id }}" class="form-label small">Reemplazar imagen</label>
                          <input type="file" class="form-control form-control-sm" id="replace_image_{{ $image->id }}" name="replace_image_{{ $image->id }}" accept="image/*">
                        </div>
                      </div>
                    </div>
                    @endforeach
                  </div>
                  @endif

                  @if($otherImages->count() < 2)
                  <div class="mt-3">
                    <label class="form-label">Agregar Imágenes Secundarias</label>
                    @for($i = $otherImages->count(); $i < 2; $i++)
                    <div class="mb-2">
                      <label for="additional_image_{{ $i }}" class="form-label small">Imagen Secundaria {{ $i + 1 }}</label>
                      <input type="file" class="form-control" id="additional_image_{{ $i }}" name="additional_images[]" accept="image/*">
                    </div>
                    @endfor
                    <small class="text-muted">Formatos: JPG, PNG, WEBP. Tamaño máximo: 2MB por imagen</small>
                  </div>
                  @endif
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
                    <input type="number" name="weight" class="form-control" value="{{ $product->weight }}" step="0.1">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Material Principal</label>
                    <input type="text" name="material" class="form-control" value="{{ $product->material }}">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Color</label>
                    <input type="text" name="color" class="form-control" value="{{ $product->color }}">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Dimensiones</label>
                    <input type="text" name="dimensions" class="form-control" value="{{ $product->dimensions }}" placeholder="Ej: 45 x 12 x 3 cm">
                    <small class="text-muted">Formato: Largo x Ancho x Alto</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Acabado</label>
                    <select name="finish" class="form-select">
                      <option value="">Seleccionar acabado...</option>
                      <option value="Pulido brillante" {{ $product->finish == 'Pulido brillante' ? 'selected' : '' }}>Pulido brillante</option>
                      <option value="Mate" {{ $product->finish == 'Mate' ? 'selected' : '' }}>Mate</option>
                      <option value="Envejecido" {{ $product->finish == 'Envejecido' ? 'selected' : '' }}>Envejecido</option>
                      <option value="Texturizado" {{ $product->finish == 'Texturizado' ? 'selected' : '' }}>Texturizado</option>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Origen</label>
                    <input type="text" name="origin" class="form-control" value="{{ $product->origin }}">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Garantía (años)</label>
                    <input type="number" name="warranty_years" class="form-control" value="{{ $product->warranty_years }}" min="0" max="10">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Cuidados Especiales</label>
                    <input type="text" name="care_instructions" class="form-control" value="{{ $product->care_instructions }}" placeholder="Ej: No exponer al agua">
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
                  <input type="number" name="price" class="form-control" value="{{ $product->price }}" step="0.01" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Precio de Costo (€)</label>
                  <input type="number" name="cost_price" class="form-control" value="{{ $product->cost_price }}" step="0.01">
                </div>
                <div class="mb-3">
                  <label class="form-label">Stock Actual *</label>
                  <input type="number" name="stock_quantity" class="form-control" value="{{ $product->stock_quantity }}" min="0" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Stock Mínimo</label>
                  <input type="number" name="min_stock" class="form-control" value="{{ $product->min_stock }}" min="0">
                </div>
                <div class="mb-3">
                  <label class="form-label">Descuento (%)</label>
                  <input type="number" name="discount" class="form-control" value="{{ $product->discount }}" min="0" max="100">
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="track_inventory" id="trackStock" value="1" {{ $product->track_inventory ? 'checked' : '' }}>
                    <label class="form-check-label" for="trackStock">
                      Controlar inventario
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
                  <input type="text" name="meta_title" class="form-control" value="{{ $product->meta_title }}" placeholder="Collar Mediterráneo - Joyería Artesanal">
                </div>
                <div class="mb-3">
                  <label class="form-label">Meta Descripción</label>
                  <textarea name="meta_description" class="form-control" rows="3" placeholder="Descripción para motores de búsqueda...">{{ $product->meta_description }}</textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Palabras Clave</label>
                  <input type="text" name="keywords" class="form-control" value="{{ $product->keywords }}" placeholder="collar, plata, mediterráneo">
                  <small class="text-muted">Separar con comas</small>
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="featured" id="featured" value="1" {{ $product->featured ? 'checked' : '' }}>
                    <label class="form-check-label" for="featured">
                      Producto destacado
                    </label>
                  </div>
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="visible" id="visible" value="1" {{ $product->visible ? 'checked' : '' }}>
                    <label class="form-check-label" for="visible">
                      Visible en catálogo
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
                    <i class="bi bi-check-lg me-1"></i>Guardar Cambios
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

      <div class="modal fade" id="modalDeleteImage" tabindex="-1" aria-labelledby="modalDeleteImageLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content card-bg">
            <div class="modal-header border-0">
              <h3 class="modal-title" id="modalDeleteImageLabel">Eliminar imagen</h3>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <p>¿Seguro que querés eliminar la <strong id="imageNameToDelete">imagen</strong>? Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer border-0">
              <button class="btn btn-light-custom" data-bs-dismiss="modal">Cancelar</button>
              <button class="custom-btn btn-secondary-custom" id="confirmModalDeleteImage">Eliminar</button>
            </div>
          </div>
        </div>
      </div>

    </div>
  

@endsection
