@extends('layouts.admin')

@section('title', 'Productos — Admin')

@section('active-products', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <!-- Encabezado + acciones -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Productos</h1>
          <p class="text-muted mb-0">Gestioná tu catálogo: crear, editar, eliminar y ver detalle</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.products.create') }}" class="custom-btn btn-primary-custom btn-small">
            <i class="bi bi-plus-lg me-1"></i>Nuevo producto
          </a>
        </div>
      </div>

      <!-- Mensajes de notificación -->
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif
      <div id="productDeleteMessage" class="mb-4"></div>

      <!-- Filtros -->
      <div class="dashboard-card mb-4">
        <div class="dashboard-card-header flex-wrap">
          <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-funnel"></i>
              <span class="small text-muted">Categoría: Todas</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('admin.products.index') }}" id="searchFormProducts">
              <div class="input-group input-group-sm">
                <input
                  class="form-control"
                  type="search"
                  name="search"
                  id="searchInput"
                  value="{{ request('search') }}"
                  placeholder="Buscar producto, SKU…">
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
          <h2 class="custom-h2">Listado de Productos</h2>
        </div>

        <div class="dashboard-card-body table-container">
          <div class="table-responsive">
            <table class="table table-hover mb-0 product-table">
              <thead>
                <tr>
                  <th>Producto</th>
                  <th class="mobile-hidden">Img</th>
                  <th class="mobile-hidden">SKU</th>
                  <th class="mobile-hidden">Categoría</th>
                  <th class="mobile-hidden">Precio</th>
                  <th class="mobile-hidden">Stock</th>
                  <th class="mobile-hidden">Estado</th>
                  <th class="actions-cell">Acciones</th>
                </tr>
              </thead>
              <tbody>
                @forelse($products as $product)
                  @php
                    $primaryImage = $product->images->where('is_primary', true)->first();
                    $imageUrl = $primaryImage ? $primaryImage->image_url : 'assets/imgs/products/default.webp';
                  @endphp
                  <tr>
                    <td>
                      <div class="d-flex flex-column">
                        <span class="fw-semibold">{{ $product->name }}</span>
                        <small class="text-muted">{{ $product->short_description }}</small>
                      </div>
                    </td>
                    <td class="mobile-hidden text-center">
                      <img class="product-thumb rounded" src="{{ asset($imageUrl) }}" alt="{{ $product->name }}" width="40">
                    </td>
                    <td class="mobile-hidden">{{ $product->sku }}</td>
                    <td class="mobile-hidden"><span class="badge badge-custom-secondary">{{ $product->category->name }}</span></td>
                    <td class="mobile-hidden">€{{ number_format($product->price, 2, ',', '.') }}</td>
                    <td class="mobile-hidden">{{ $product->stock_quantity }}</td>
                    <td class="mobile-hidden">
                      <x-admin.status-badge :status="$product->status" />
                    </td>
                    <td class="actions-cell">
                      <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-light-custom"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-light-custom"><i class="bi bi-pencil"></i></a>
                        <button class="btn btn-light-custom btn-delete-product" data-product-id="{{ $product->id }}" data-bs-toggle="modal"
                          data-bs-target="#modalDeleteProduct"><i class="bi bi-trash3"></i></button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="8" class="text-center py-4">
                      <p class="text-muted mb-0">No hay productos disponibles</p>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>


      <form id="deleteProductForm" method="POST" class="d-none">
        @csrf
        @method('DELETE')
      </form>

      <!-- MODALES -->
      <x-admin.modal-confirm
        id="modalDeleteProduct"
        title="Eliminar producto"
        message="¿Seguro que querés eliminar este producto? Esta acción no se puede deshacer."
      />
    </div> <!-- Cierre del container -->
  </main>

  <!-- FOOTER -->
  <x-footer />

  <script src="{{ asset('js/admin-search.js') }}"></script>
@endsection
