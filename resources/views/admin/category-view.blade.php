@extends('layouts.admin')

@section('title', 'Ver Categoría — Admin')

@section('active-categories', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <!-- Breadcrumb -->
      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['url' => route('admin.categories.index'), 'label' => 'Categorías'],
        ['label' => 'Ver Categoría', 'active' => true]
      ]" />

      <!-- Encabezado -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">{{ $category->name }}</h1>
          <p class="text-muted mb-0">Detalles de la categoría y productos asociados</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.categories.edit', $category->id) }}" class="custom-btn btn-primary-custom btn-small">
            <i class="bi bi-pencil me-1"></i>Editar categoría
          </a>
          <a href="{{ route('admin.categories.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver
          </a>
        </div>
      </div>

      <div class="row">
        <!-- Información de la categoría -->
        <div class="col-lg-8">
          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Información de la Categoría</h2>
              <x-admin.status-badge :status="$category->status" />
            </div>
            <div class="dashboard-card-body">
              <div class="row">
                <div class="col-md-5 mb-4">
                  <!-- Imagen de la categoría -->
                  <div class="text-center">
                    @if($category->image_url)
                    <img src="{{ asset('storage/' . $category->image_url) }}"
                      alt="Imagen representativa de la categoría {{ $category->name }}"
                      class="img-fluid rounded mb-2" width="250">
                    @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 250px;">
                      <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                    </div>
                    @endif
                  </div>
                </div>
                <div class="col-md-7">
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Nombre de la Categoría</label>
                      <p class="mb-0">{{ $category->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Código</label>
                      <p class="mb-0">{{ $category->code }}</p>
                    </div>
                    <div class="col-12 mb-3">
                      <label class="form-label fw-semibold">Descripción</label>
                      <p class="mb-0">{{ $category->description }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Estado</label>
                      <p class="mb-0">
                        <x-admin.status-badge :status="$category->status" />
                      </p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Orden</label>
                      <p class="mb-0">{{ $category->display_order ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Total de Productos</label>
                      <p class="mb-0">
                        <span class="badge badge-custom-primary">{{ $category->products_count }} productos</span>
                      </p>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Productos Activos</label>
                      <p class="mb-0">
                        <span class="badge badge-custom-success">{{ $category->active_products_count ?? 0 }} productos</span>
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Productos de esta categoría -->
          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Productos de la Categoría</h2>
              <div class="d-flex gap-2">
                <a href="{{ route('admin.products.create') }}" class="custom-btn btn-primary-custom btn-small">
                  <i class="bi bi-plus-lg me-1"></i>Nuevo producto
                </a>
              </div>
            </div>
            <div class="dashboard-card-body table-container">
              <div class="table-responsive">
                <table class="table table-hover mb-0 product-table">
                  <thead>
                    <tr>
                      <th>Producto</th>
                      <th class="mobile-hidden">Img</th>
                      <th class="mobile-hidden">SKU</th>
                      <th class="mobile-hidden">Precio</th>
                      <th class="mobile-hidden">Stock</th>
                      <th class="mobile-hidden">Estado</th>
                      <th class="actions-cell">Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($category->products as $product)
                    <tr>
                      <td>
                        <div class="d-flex flex-column">
                          <span class="fw-semibold">{{ $product->name }}</span>
                          <small class="text-muted">{{ $product->short_description }}</small>
                        </div>
                      </td>
                      <td class="mobile-hidden text-center">
                        @php
                          $primaryImage = $product->images->firstWhere('is_primary', true);
                          $imagePath = $primaryImage ? $primaryImage->image_url : 'imgs/default.webp';
                        @endphp
                        <img class="product-thumb rounded"
                          src="{{ asset('storage/' . $imagePath) }}"
                          alt="{{ $product->name }}"
                          width="40">
                      </td>
                      <td class="mobile-hidden">{{ $product->sku }}</td>
                      <td class="mobile-hidden">{{ number_format($product->price, 2, ',', '.') }}</td>
                      <td class="mobile-hidden">{{ $product->stock_quantity }}</td>
                      <td class="mobile-hidden">
                        <x-admin.status-badge :status="$product->status" />
                      </td>
                      <td class="actions-cell">
                        <div class="btn-group btn-group-sm">
                          <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-light-custom" title="Ver producto"><i
                              class="bi bi-eye"></i></a>
                          <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-light-custom" title="Editar producto"><i
                              class="bi bi-pencil"></i></a>
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="7" class="text-center text-muted py-4">
                        No hay productos asociados a esta categoría
                      </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>

              <!-- Paginación para productos -->
              <div
                class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center gap-3 mt-3 mb-3">
                <p class="text-muted small mb-0 ms-2">Mostrando 1-5 de 12 productos</p>
                <nav aria-label="Paginación de productos" class="me-md-3">
                  <ul class="custom-pagination">
                    <li class="page-item disabled"><a class="page-link">Anterior</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link">Siguiente</a></li>
                  </ul>
                </nav>
              </div>
            </div>
          </div>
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
                <p class="mb-0">{{ $category->created_at->format('d \d\e F, Y') }}</p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Última Actualización</label>
                <p class="mb-0">{{ $category->updated_at->format('d \d\e F, Y') }}</p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Slug</label>
                <p class="mb-0">{{ $category->slug }}</p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Mostrar en Menú</label>
                <p class="mb-0">
                  @if($category->show_in_menu ?? true)
                    <span class="badge badge-custom-success"><i class="bi bi-check-lg"></i> Sí</span>
                  @else
                    <span class="badge badge-custom-secondary"><i class="bi bi-x-lg"></i> No</span>
                  @endif
                </p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Categoría Destacada</label>
                <p class="mb-0">
                  @if($category->is_featured ?? false)
                    <span class="badge badge-custom-warning"><i class="bi bi-star"></i> Destacada</span>
                  @else
                    <span class="badge badge-custom-secondary">No destacada</span>
                  @endif
                </p>
              </div>
            </div>
          </div>

          <!-- Estadísticas de la categoría -->
          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Estadísticas</h2>
            </div>
            <div class="dashboard-card-body">
              <div class="mb-3">
                <label class="form-label fw-semibold">Productos Vendidos</label>
                <p class="mb-0">
                  <span class="badge badge-custom-success">156 unidades</span>
                </p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Ingresos Generados</label>
                <p class="mb-0 fs-5 fw-bold text-success">€15,240,00</p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Producto Más Vendido</label>
                <p class="mb-0">Collar Mediterráneo</p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Stock Total</label>
                <p class="mb-0">
                  <span class="badge bg-info">40 unidades</span>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </main>

  <x-footer />
@endsection
