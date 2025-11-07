@extends('layouts.admin')

@section('title', 'Editar Orden — Admin')

@section('active-orders', 'active')

@section('content')

    <div class="container">

      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['url' => route('admin.orders.index'), 'label' => 'Órdenes'],
        ['label' => 'Editar Orden', 'active' => true]
      ]" />

      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Editar Orden {{ $order->order_number }}</h1>
          <p class="text-muted mb-0">Modificar los detalles de la orden</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-eye me-1"></i>Ver orden
          </a>
          <a href="{{ route('admin.orders.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver
          </a>
        </div>
      </div>

      <!-- Mensajes de notificación superior -->
      <div id="orderEditMessage" class="mb-4"></div>

      <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="dashboard-card mb-4">
          <div class="dashboard-card-header">
            <h2 class="custom-h2">Detalles de la Orden</h2>
          </div>
          <div class="dashboard-card-body">
            <div class="row">
              <div class="col-lg-4 mb-3">
                <label class="form-label text-muted small">ID de la Orden</label>
                <input type="text" class="form-control fw-semibold fs-5 border-0 bg-transparent p-0" value="{{ $order->order_number }}" readonly>
              </div>
              <div class="col-lg-4 mb-3">
                <label class="form-label text-muted small">Fecha de Creación</label>
                <input type="text" class="form-control fw-semibold fs-6 border-0 bg-transparent p-0" value="{{ $order->created_at->format('d/m/Y H:i') }}" readonly>
              </div>
              <div class="col-lg-4 mb-3">
                <label class="form-label">Estado *</label>
                <select class="form-select" name="status" required>
                  <option value="" disabled {{ $order->status ? '' : 'selected' }}>Seleccionar estado...</option>
                  <option value="Pendiente" {{ $order->status === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                  <option value="Procesando" {{ $order->status === 'Procesando' ? 'selected' : '' }}>Procesando</option>
                  <option value="Completada" {{ $order->status === 'Completada' ? 'selected' : '' }}>Completada</option>
                  <option value="Cancelada" {{ $order->status === 'Cancelada' ? 'selected' : '' }}>Cancelada</option>
                </select>
              </div>
              <div class="col-lg-12 mb-3">
                <label class="form-label">Número de Seguimiento</label>
                <input type="text" class="form-control" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="Ej: 1Z999AA10123456784">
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

                <div class="d-none d-md-block">
                  <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>Producto</th>
                          <th class="text-center">Cantidad</th>
                          <th class="text-end">Precio Unit.</th>
                          <th class="text-end">Subtotal</th>
                          <th class="text-center">Acciones</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($order->items as $item)
                        @php
                          $primaryImage = $item->product->images->where('is_primary', true)->first();
                          $imageUrl = $primaryImage ? $primaryImage->image_url : 'imgs/default.webp';
                        @endphp
                        <tr>
                          <td>
                            <div class="d-flex align-items-center gap-3">
                              <img src="{{ asset('storage/' . $imageUrl) }}"
                                alt="{{ $item->product->name }}" class="product-thumb rounded flex-shrink-0" width="25">
                              <div>
                                <div class="fw-semibold">{{ $item->product->name }}</div>
                                <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                              </div>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="quantity-controls d-flex align-items-center justify-content-center">
                              <button type="button" class="custom-btn btn-outline-custom btn-small btn-quantity"
                                data-action="decrease"
                                data-item-id="{{ $item->id }}">
                                <i class="bi bi-dash"></i>
                              </button>
                              <span class="mx-2 quantity-value">{{ $item->quantity }}</span>
                              <button type="button" class="custom-btn btn-outline-custom btn-small btn-quantity"
                                data-action="increase"
                                data-item-id="{{ $item->id }}">
                                <i class="bi bi-plus"></i>
                              </button>
                            </div>
                          </td>
                          <td class="text-end">€{{ number_format($item->unit_price, 2, ',', '.') }}</td>
                          <td class="text-end">€{{ number_format($item->unit_price * $item->quantity, 2, ',', '.') }}</td>
                          <td class="text-center">
                            <button type="button" class="custom-btn btn-danger-custom btn-sm btn-delete-order-item"
                              data-item-id="{{ $item->id }}"
                              data-product-name="{{ $item->product->name }}"
                              data-bs-toggle="modal"
                              data-bs-target="#modalDeleteOrderItem">
                              <i class="bi bi-trash3"></i>
                            </button>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="5" class="text-center text-muted py-4">
                            No hay productos en esta orden. Usa el buscador de arriba para agregar productos.
                          </td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>

                <div class="d-md-none">
                  @forelse($order->items as $item)
                  @php
                    $primaryImage = $item->product->images->where('is_primary', true)->first();
                    $imageUrl = $primaryImage ? $primaryImage->image_url : 'imgs/default.webp';
                  @endphp
                  <div class="border mb-3 p-3 product-card-mobile">
                    <div class="d-flex align-items-start gap-3 mb-3">
                    <img src="{{ asset('storage/' . $imageUrl) }}"
                      alt="{{ $item->product->description ?? $item->product->name }}"
                      class="product-thumb rounded flex-shrink-0" width="50">
                      <div class="flex-grow-1">
                        <h3 class="custom-h3 mb-1">{{ $item->product->name }}</h3>
                        <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                      </div>
                    </div>

                    <div class="text-center">
                      <div class="mb-3">
                        <label class="form-label small text-muted mb-2">Cantidad</label>
                        <div class="quantity-controls d-flex align-items-center justify-content-center">
                          <button type="button" class="custom-btn btn-outline-custom btn-small btn-quantity"
                            data-action="decrease"
                            data-item-id="{{ $item->id }}">
                            <i class="bi bi-dash"></i>
                          </button>
                          <span class="mx-2 quantity-value">{{ $item->quantity }}</span>
                          <button type="button" class="custom-btn btn-outline-custom btn-small btn-quantity"
                            data-action="increase"
                            data-item-id="{{ $item->id }}">
                            <i class="bi bi-plus"></i>
                          </button>
                        </div>
                      </div>

                      <div class="mb-3">
                        <label class="form-label small text-muted mb-1">Precio Unit.</label>
                        <div class="fw-semibold">€{{ number_format($item->unit_price, 2, ',', '.') }}</div>
                      </div>

                      <div class="mb-3">
                        <label class="form-label small text-muted mb-1">Subtotal</label>
                        <div class="fs-5 fw-semibold">€{{ number_format($item->unit_price * $item->quantity, 2, ',', '.') }}</div>
                      </div>

                      <div>
                        <button type="button" class="custom-btn btn-danger-custom btn-sm btn-delete-order-item"
                          data-item-id="{{ $item->id }}"
                          data-product-name="{{ $item->product->name }}"
                          data-bs-toggle="modal"
                          data-bs-target="#modalDeleteOrderItem">
                          <i class="bi bi-trash3"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                  @empty
                  <div class="text-center text-muted py-4">
                    No hay productos en esta orden. Usa el buscador de arriba para agregar productos.
                  </div>
                  @endforelse
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-6">
                <div class="dashboard-card mb-4">
                  <div class="dashboard-card-header">
                    <h2 class="custom-h2">Cliente</h2>
                  </div>
                  <div class="dashboard-card-body">
                    <div class="mb-3">
                      <label class="form-label fw-semibold">ID</label>
                      <p class="mb-0">{{ $order->user->id }}</p>
                    </div>
                    <div class="mb-3">
                      <label class="form-label fw-semibold">Email</label>
                      <p class="mb-0">{{ $order->user->email }}</p>
                    </div>
                    <div class="mb-3">
                      <label class="form-label fw-semibold">Nombre</label>
                      <p class="mb-0">{{ $order->user->first_name }}</p>
                    </div>
                    <div class="mb-3">
                      <label class="form-label fw-semibold">Apellido</label>
                      <p class="mb-0">{{ $order->user->last_name }}</p>
                    </div>
                    <div class="mb-3">
                      <label class="form-label fw-semibold">Teléfono</label>
                      <p class="mb-0">{{ $order->user->phone ?? 'N/A' }}</p>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg-6">
                <div class="dashboard-card mb-4">
                  <div class="dashboard-card-header">
                    <h2 class="custom-h2">Dirección de Envío</h2>
                  </div>
                  <div class="dashboard-card-body">
                    <div class="mb-3">
                      <label class="form-label">Dirección</label>
                      <input type="text" name="address" class="form-control" value="{{ $order->shippingAddress->address ?? '' }}">
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Piso, Puerta</label>
                      <input type="text" name="floor_door" class="form-control" value="{{ $order->shippingAddress->floor_door ?? '' }}">
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Código Postal</label>
                      <input type="text" name="postal_code" class="form-control" value="{{ $order->shippingAddress->postal_code ?? '' }}">
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Ciudad</label>
                      <input type="text" name="city" class="form-control" value="{{ $order->shippingAddress->city ?? '' }}">
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Comunidad Autónoma</label>
                      <select class="form-select" name="autonomous_community">
                        <option value="">Seleccionar comunidad...</option>
                        <option value="Andalucía" {{ optional($order->shippingAddress)->autonomous_community === 'Andalucía' ? 'selected' : '' }}>Andalucía</option>
                        <option value="Aragón" {{ optional($order->shippingAddress)->autonomous_community === 'Aragón' ? 'selected' : '' }}>Aragón</option>
                        <option value="Asturias" {{ optional($order->shippingAddress)->autonomous_community === 'Asturias' ? 'selected' : '' }}>Asturias</option>
                        <option value="Islas Baleares" {{ optional($order->shippingAddress)->autonomous_community === 'Islas Baleares' ? 'selected' : '' }}>Islas Baleares</option>
                        <option value="Islas Canarias" {{ optional($order->shippingAddress)->autonomous_community === 'Islas Canarias' ? 'selected' : '' }}>Islas Canarias</option>
                        <option value="Cantabria" {{ optional($order->shippingAddress)->autonomous_community === 'Cantabria' ? 'selected' : '' }}>Cantabria</option>
                        <option value="Castilla-La Mancha" {{ optional($order->shippingAddress)->autonomous_community === 'Castilla-La Mancha' ? 'selected' : '' }}>Castilla-La Mancha</option>
                        <option value="Castilla y León" {{ optional($order->shippingAddress)->autonomous_community === 'Castilla y León' ? 'selected' : '' }}>Castilla y León</option>
                        <option value="Cataluña" {{ optional($order->shippingAddress)->autonomous_community === 'Cataluña' ? 'selected' : '' }}>Cataluña</option>
                        <option value="Ceuta" {{ optional($order->shippingAddress)->autonomous_community === 'Ceuta' ? 'selected' : '' }}>Ceuta</option>
                        <option value="Extremadura" {{ optional($order->shippingAddress)->autonomous_community === 'Extremadura' ? 'selected' : '' }}>Extremadura</option>
                        <option value="Galicia" {{ optional($order->shippingAddress)->autonomous_community === 'Galicia' ? 'selected' : '' }}>Galicia</option>
                        <option value="Comunidad de Madrid" {{ optional($order->shippingAddress)->autonomous_community === 'Comunidad de Madrid' ? 'selected' : '' }}>Comunidad de Madrid</option>
                        <option value="Melilla" {{ optional($order->shippingAddress)->autonomous_community === 'Melilla' ? 'selected' : '' }}>Melilla</option>
                        <option value="Región de Murcia" {{ optional($order->shippingAddress)->autonomous_community === 'Región de Murcia' ? 'selected' : '' }}>Región de Murcia</option>
                        <option value="Navarra" {{ optional($order->shippingAddress)->autonomous_community === 'Navarra' ? 'selected' : '' }}>Navarra</option>
                        <option value="País Vasco" {{ optional($order->shippingAddress)->autonomous_community === 'País Vasco' ? 'selected' : '' }}>País Vasco</option>
                        <option value="La Rioja" {{ optional($order->shippingAddress)->autonomous_community === 'La Rioja' ? 'selected' : '' }}>La Rioja</option>
                        <option value="Comunidad Valenciana" {{ optional($order->shippingAddress)->autonomous_community === 'Comunidad Valenciana' ? 'selected' : '' }}>Comunidad Valenciana</option>
                      </select>
                    </div>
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
                  <span class="fw-semibold" id="subtotalProductos">€{{ number_format($order->subtotal ?? 0, 2, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span class="text-muted">Envío:</span>
                  <span class="fw-semibold text-success" id="costoEnvio">
                    @if($order->shipping_cost > 0)
                      €{{ number_format($order->shipping_cost, 2, ',', '.') }}
                    @else
                      Gratuito
                    @endif
                  </span>
                </div>
                <hr class="my-3">
                <div class="d-flex justify-content-between">
                  <span class="fw-bold fs-5">Total:</span>
                  <span class="fw-bold fs-5" id="total">€{{ number_format($order->total ?? 0, 2, ',', '.') }}</span>
                </div>
              </div>
            </div>

            <div class="dashboard-card mb-4">
              <div class="dashboard-card-header">
                <h2 class="custom-h2">Método de Pago</h2>
              </div>
              <div class="dashboard-card-body">
                <div class="mb-3">
                  <label class="form-label fw-semibold">Método</label>
                  <p class="mb-0">
                    <i class="bi bi-credit-card me-1"></i>
                    {{ ucfirst($order->payment_method) }}
                  </p>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold">Estado del Pago</label>
                  <p class="mb-0">
                    <span class="status-badge status-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'pending' ? 'process' : 'cancel') }}">
                      {{ ucfirst($order->payment_status) }}
                    </span>
                  </p>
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
                  <button type="button" class="custom-btn btn-secondary-custom"
                    data-redirect="{{ route('admin.orders.index') }}">
                    <i class="bi bi-x-lg me-1"></i>Cancelar Edición
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>

    </div>
  

  <div class="modal fade" id="modalDeleteOrderItem" tabindex="-1" aria-labelledby="modalDeleteOrderItemLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalDeleteOrderItemLabel">Confirmar Eliminación</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>¿Seguro que querés eliminar <strong id="productNameToDelete"></strong> de esta orden?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="custom-btn btn-secondary-custom" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="custom-btn btn-danger-custom" id="confirmModalDeleteOrderItem">Eliminar</button>
        </div>
      </div>
    </div>
  </div>

@endsection
