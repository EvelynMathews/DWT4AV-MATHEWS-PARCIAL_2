@extends('layouts.admin')

@section('title', 'Ver Producto — Admin')

@section('active-products', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <!-- Breadcrumb -->
      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['url' => route('admin.products.index'), 'label' => 'Productos'],
        ['label' => 'Ver Producto', 'active' => true]
      ]" />

      <!-- Encabezado -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">{{ $product->name }}</h1>
          <p class="text-muted mb-0">Detalles completos del producto</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.products.edit', $product->id) }}" class="custom-btn btn-primary-custom btn-small">
            <i class="bi bi-pencil me-1"></i>Editar producto
          </a>
          <a href="{{ route('admin.products.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver
          </a>
        </div>
      </div>

      <div class="row">
        <!-- Imagen y detalles principales -->
        <div class="col-lg-8">
          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Información del Producto</h2>
              <x-admin.status-badge :status="$product->status" />
            </div>
            <div class="dashboard-card-body">
              <div class="row">
                <div class="col-md-5 mb-4">
                  @php
                    $primaryImage = $product->images->where('is_primary', true)->first();
                    $otherImages = $product->images->where('is_primary', false);
                  @endphp

                  <!-- Imagen principal -->
                  <div class="mb-4">
                    <h3 class="mb-3">Imagen principal</h3>
                    <div class="text-center">
                      @if($primaryImage)
                        <img src="{{ asset('storage/' . $primaryImage->image_url) }}" alt="{{ $product->name }} - Imagen principal" class="img-fluid rounded mb-2" width="200">
                      @else
                        <img src="{{ asset('storage/imgs/default.webp') }}" alt="{{ $product->name }} - Sin imagen" class="img-fluid rounded mb-2" width="200">
                      @endif
                    </div>
                  </div>

                  <!-- Otras imágenes -->
                  @if($otherImages->count() > 0)
                  <div class="mb-3">
                    <h3 class="mb-3">Otras Imágenes</h3>

                    <div class="row">
                      @foreach($otherImages as $image)
                      <div class="col-6 mb-3">
                        <div class="text-center">
                          <img src="{{ asset('storage/' . $image->image_url) }}" alt="{{ $image->alt_text ?? $product->name }}" class="img-fluid rounded mb-2" width="100">
                        </div>
                      </div>
                      @endforeach
                    </div>
                  </div>
                  @endif
                </div>
                <div class="col-md-7">
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Nombre del Producto</label>
                      <p class="mb-0">{{ $product->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">SKU</label>
                      <p class="mb-0">{{ $product->sku }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Categoría</label>
                      <p class="mb-0"><span class="badge text-bg-light">{{ $product->category->name ?? 'Sin categoría' }}</span></p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Precio</label>
                      <p class="mb-0 fs-5 fw-bold">€{{ number_format($product->price, 2, ',', '.') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Stock Disponible</label>
                      <p class="mb-0">
                        <span class="badge badge-custom-{{ $product->stock > 5 ? 'success' : 'warning' }}">{{ $product->stock }} unidades</span>
                      </p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Estado</label>
                      <p class="mb-0"><x-admin.status-badge :status="$product->status" /></p>
                    </div>
                    <div class="col-12 mb-3">
                      <label class="form-label fw-semibold">Descripción</label>
                      <p class="mb-0">{{ $product->description }}</p>
                    </div>
                    @if($product->weight)
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Peso</label>
                      <p class="mb-0">{{ $product->weight }} gramos</p>
                    </div>
                    @endif
                    @if($product->material)
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Material</label>
                      <p class="mb-0">{{ $product->material }}</p>
                    </div>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Especificaciones técnicas -->
          @if($product->dimensions || $product->weight || $product->material || $product->finish || $product->origin || $product->warranty)
          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Especificaciones Técnicas</h2>
            </div>
            <div class="dashboard-card-body">
              <div class="row">
                @if($product->dimensions)
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-semibold">Dimensiones</label>
                  <p class="mb-0">{{ $product->dimensions }}</p>
                </div>
                @endif
                @if($product->weight)
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-semibold">Peso</label>
                  <p class="mb-0">{{ $product->weight }} gramos</p>
                </div>
                @endif
                @if($product->material)
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-semibold">Material Principal</label>
                  <p class="mb-0">{{ $product->material }}</p>
                </div>
                @endif
                @if($product->finish)
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-semibold">Acabado</label>
                  <p class="mb-0">{{ $product->finish }}</p>
                </div>
                @endif
                @if($product->origin)
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-semibold">Origen</label>
                  <p class="mb-0">{{ $product->origin }}</p>
                </div>
                @endif
                @if($product->warranty)
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-semibold">Garantía</label>
                  <p class="mb-0">{{ $product->warranty }} años</p>
                </div>
                @endif
              </div>
            </div>
          </div>
          @endif
        </div>

        <!-- Sidebar con información adicional -->
        <div class="col-lg-4">
          <!-- Información del sistema -->
          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Información del Sistema</h2>
            </div>
            <div class="dashboard-card-body">
              <div class="mb-3">
                <label class="form-label fw-semibold">Fecha de Creación</label>
                <p class="mb-0">{{ $product->created_at->format('d \d\e F, Y') }}</p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Última Actualización</label>
                <p class="mb-0">{{ $product->updated_at->format('d \d\e F, Y') }}</p>
              </div>
              @if($product->user)
              <div class="mb-3">
                <label class="form-label fw-semibold">Creado por</label>
                <p class="mb-0">{{ $product->user->name ?? 'Admin Principal' }}</p>
              </div>
              @endif
            </div>
          </div>

          <!-- Estadísticas de ventas -->
          @if($product->units_sold || $product->revenue || $product->min_stock)
          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Estadísticas de Ventas</h2>
            </div>
            <div class="dashboard-card-body">
              @if($product->units_sold)
              <div class="mb-3">
                <label class="form-label fw-semibold">Unidades Vendidas</label>
                <p class="mb-0">
                  <span class="badge badge-custom-success">{{ $product->units_sold }} unidades</span>
                </p>
              </div>
              @endif
              @if($product->revenue)
              <div class="mb-3">
                <label class="form-label fw-semibold">Ingresos Generados</label>
                <p class="mb-0 fs-5 fw-bold text-success">€{{ number_format($product->revenue, 2, ',', '.') }}</p>
              </div>
              @endif
              @if($product->min_stock)
              <div class="mb-3">
                <label class="form-label fw-semibold">Stock Mínimo</label>
                <p class="mb-0">{{ $product->min_stock }} unidades</p>
              </div>
              @endif
            </div>
          </div>
          @endif

        </div>
      </div>

      <!-- Modal de eliminar -->
      <div class="modal fade" id="modalDeleteProduct" tabindex="-1" aria-labelledby="modalDeleteProductLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content card-bg">
            <div class="modal-header border-0">
              <h3 class="modal-title" id="modalDeleteProductLabel">Eliminar producto</h3>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              ¿Seguro que querés eliminar <strong>"{{ $product->name }}"</strong>? Esta acción no se puede deshacer.
            </div>
            <div class="modal-footer border-0">
              <button class="btn btn-light-custom" data-bs-dismiss="modal">Cancelar</button>
              <button class="custom-btn btn-secondary-custom">Eliminar</button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </main>

  <x-footer />
@endsection
