@extends('layouts.admin')

@section('title', 'Nueva Orden — Admin')

@section('active-orders', 'active')

@section('content')

    <div class="container">

      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['url' => route('admin.orders.index'), 'label' => 'Órdenes'],
        ['label' => 'Nueva Orden', 'active' => true]
      ]" />

      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Crear Nueva Orden</h1>
          <p class="text-muted mb-0">Complete la información necesaria para crear una nueva orden</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.orders.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver
          </a>
        </div>
      </div>

      <div id="orderNewMessage" class="mb-4"></div>

      <form action="{{ route('admin.orders.store') }}" method="POST" id="orderForm">
        @csrf

        <div class="dashboard-card mb-4">
          <div class="dashboard-card-header">
            <h2 class="custom-h2">Información Básica</h2>
          </div>
          <div class="dashboard-card-body">
            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Número de Orden *</label>
                <input type="text" name="order_number" class="form-control" placeholder="Ej: ORD-2025-001" required>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Cliente *</label>
                <select name="user_id" class="form-select" required>
                  <option value="">Seleccionar cliente...</option>
                  @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->first_name }} {{ $user->last_name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Estado *</label>
                <select name="status" class="form-select" required>
                  <option value="" disabled>Seleccionar estado...</option>
                  <option value="Pendiente" selected>Pendiente</option>
                  <option value="Procesando">Procesando</option>
                  <option value="Completada">Completada</option>
                  <option value="Cancelada">Cancelada</option>
                </select>
              </div>
              <div class="col-12 mb-3">
                <label class="form-label">Número de Seguimiento</label>
                <input type="text" name="tracking_number" class="form-control" placeholder="Ej: 1Z999AA10123456784">
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-8">

            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Productos</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="mb-4">
                  <label class="form-label">Buscar Producto para Agregar</label>
                  <div class="dropdown">
                    <div class="input-group">
                      <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                      <input type="text" class="form-control border-start-0" id="productSearch"
                        placeholder="Buscar producto por nombre o SKU..." autocomplete="new-password" spellcheck="false">
                    </div>
                    <div class="dropdown-menu w-100 admin-order-dropdown" id="productDropdown">
                      @foreach($products as $product)
                        @php
                          $primaryImage = $product->images->where('is_primary', true)->first();
                          $imageUrl = $primaryImage ? asset('storage/' . $primaryImage->image_url) : asset('storage/imgs/default.webp');
                          $isOutOfStock = $product->stock_quantity <= 0;
                          $stockBadgeClass = $product->stock_quantity > 10 ? 'bg-success' : ($product->stock_quantity > 0 ? 'bg-warning' : 'bg-danger');
                          $stockText = $product->stock_quantity > 0 ? "Stock: {$product->stock_quantity}" : 'Sin stock';
                        @endphp
                        <a class="dropdown-item product-option {{ $isOutOfStock ? 'disabled' : '' }}" href="#"
                          data-sku="{{ $product->sku }}"
                          data-name="{{ $product->name }}"
                          data-description="{{ $product->description }}"
                          data-price="{{ $product->price }}"
                          data-stock="{{ $product->stock_quantity }}"
                          data-product-id="{{ $product->id }}">
                          <div class="d-flex align-items-center">
                            <div class="me-3">
                              <img class="product-thumb rounded {{ $isOutOfStock ? 'opacity-50' : '' }}"
                                src="{{ $imageUrl }}"
                                alt="{{ $product->name }}"
                                width="40">
                            </div>
                            <div class="flex-grow-1">
                              <div class="fw-semibold {{ $isOutOfStock ? 'text-muted' : '' }}">{{ $product->name }}</div>
                              <div class="text-muted small">SKU: {{ $product->sku }}</div>
                              <div class="text-muted small">{{ Str::limit($product->description, 30) }}</div>
                            </div>
                            <div class="text-end">
                              <div class="fw-bold {{ $isOutOfStock ? 'text-muted' : '' }}">€{{ number_format($product->price, 2, ',', '.') }}</div>
                              <span class="badge {{ $stockBadgeClass }}">{{ $stockText }}</span>
                            </div>
                          </div>
                        </a>
                      @endforeach
                    </div>
                  </div>
                </div>

                <div id="productsListContainer">
                  <div class="text-center text-muted py-4">
                    No hay productos agregados. Usa el buscador de arriba para agregar productos.
                  </div>
                </div>
              </div>
            </div>

            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Dirección de Envío</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="row">
                  <div class="col-md-8 mb-3">
                    <label class="form-label">Dirección *</label>
                    <input type="text" name="address" class="form-control" placeholder="Calle, número" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Piso, Puerta</label>
                    <input type="text" name="floor_door" class="form-control" placeholder="Ej: 2º A">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Ciudad *</label>
                    <input type="text" name="city" class="form-control" placeholder="Ej: Barcelona" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Código Postal *</label>
                    <input type="text" name="postal_code" class="form-control" placeholder="Ej: 08001" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Comunidad Autónoma *</label>
                    <select name="autonomous_community" class="form-select" required>
                      <option value="">Seleccionar...</option>
                      <option value="Andalucía">Andalucía</option>
                      <option value="Aragón">Aragón</option>
                      <option value="Asturias">Asturias</option>
                      <option value="Islas Baleares">Islas Baleares</option>
                      <option value="Islas Canarias">Islas Canarias</option>
                      <option value="Cantabria">Cantabria</option>
                      <option value="Castilla-La Mancha">Castilla-La Mancha</option>
                      <option value="Castilla y León">Castilla y León</option>
                      <option value="Cataluña">Cataluña</option>
                      <option value="Ceuta">Ceuta</option>
                      <option value="Extremadura">Extremadura</option>
                      <option value="Galicia">Galicia</option>
                      <option value="Comunidad de Madrid">Comunidad de Madrid</option>
                      <option value="Melilla">Melilla</option>
                      <option value="Región de Murcia">Región de Murcia</option>
                      <option value="Navarra">Navarra</option>
                      <option value="País Vasco">País Vasco</option>
                      <option value="La Rioja">La Rioja</option>
                      <option value="Comunidad Valenciana">Comunidad Valenciana</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="col-lg-4">
            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Costos</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="d-flex justify-content-between mb-2">
                  <span class="text-muted">Subtotal productos:</span>
                  <span class="fw-semibold" id="subtotalProductos">€0,00</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span class="text-muted">Impuesto (€):</span>
                  <div class="input-group input-group-sm" style="width: 120px;">
                    <input type="number" name="tax" id="taxInput" class="form-control form-control-sm" step="0.01" min="0" value="0" placeholder="0.00">
                  </div>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span class="text-muted">Envío:</span>
                  <span class="fw-semibold text-success" id="costoEnvio">Gratuito</span>
                </div>
                <input type="hidden" name="shipping_cost" id="shipping_cost" value="0">
                <hr class="my-3">
                <div class="d-flex justify-content-between">
                  <span class="fw-bold fs-5">Total:</span>
                  <span class="fw-bold fs-5" id="total">€0,00</span>
                </div>
                <input type="hidden" name="subtotal" id="subtotalHidden" value="0">
                <input type="hidden" name="total" id="totalHidden" value="0">
              </div>
            </div>

            <div class="dashboard-card">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Acciones</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="d-grid gap-2">
                  <button type="submit" class="custom-btn btn-primary-custom">
                    <i class="bi bi-check-lg me-1"></i>Crear Orden
                  </button>
                  <a href="{{ route('admin.orders.index') }}" class="custom-btn btn-secondary-custom">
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
