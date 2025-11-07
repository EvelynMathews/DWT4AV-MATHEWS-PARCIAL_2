@extends('layouts.admin')

@section('title', 'Ver Orden — Admin')

@section('active-orders', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['url' => route('admin.orders.index'), 'label' => 'Órdenes'],
        ['label' => 'Ver Orden', 'active' => true]
      ]" />

      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Orden {{ $order->order_number }}</h1>
          <p class="text-muted mb-0">Detalles completos de la orden</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.orders.edit', $order->id) }}" class="custom-btn btn-primary-custom btn-small">
            <i class="bi bi-pencil me-1"></i>Editar orden
          </a>
          <a href="{{ route('admin.orders.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver
          </a>
        </div>
      </div>

      <div class="dashboard-card mb-4">
        <div class="dashboard-card-header">
          <h2 class="custom-h2">Detalles de la Orden</h2>
          <x-admin.status-badge :status="$order->status" />
        </div>
        <div class="dashboard-card-body">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label fw-semibold">Número de Orden</label>
              <p class="mb-0">{{ $order->order_number }}</p>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label fw-semibold">Cliente</label>
              <p class="mb-0">{{ $order->customer_name }}</p>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label fw-semibold">Fecha de Creación</label>
              <p class="mb-0">{{ $order->created_at->format('d M Y - H:i') }}</p>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-8">

          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Productos</h2>
              <span class="badge bg-light text-dark">{{ $order->items->count() }} {{ $order->items->count() === 1 ? 'producto' : 'productos' }}</span>
            </div>
            <div class="dashboard-card-body">
              <div class="d-none d-md-block">
                <div class="table-responsive">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Producto</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-end">Precio Unit.</th>
                        <th class="text-end">Subtotal</th>
                      </tr>
                    </thead>
                    <tbody>
                      {{--
                        Uso los campos que se guardan directo en order_items (name, sku, unit_price, subtotal), no los del producto
                        relacionado, porque si después el admin cambia el nombre o precio de un producto en el catálogo, las órdenes
                        viejas tienen que mantener los datos que tenían cuando el cliente compró. Es como una captura de cómo estaba
                        el producto en ese momento. Todo queda freezado en la orden para mantener el historial. (ver también user-viedw.blade.php)
                      --}}
                      @foreach($order->items as $item)
                      @php
                        $primaryImage = $item->product->images->where('is_primary', true)->first();
                        $imageUrl = $primaryImage ? $primaryImage->image_url : 'assets/imgs/products/default.webp';
                      @endphp
                      <tr>
                        <td>
                          <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset($imageUrl) }}"
                              alt="{{ $item->name }}" width="25" class="rounded">
                            <div>
                              <div class="fw-semibold">{{ $item->name }}</div>
                              <small class="text-muted">SKU: {{ $item->sku }}</small>
                            </div>
                          </div>
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">€{{ number_format($item->unit_price, 2, ',', '.') }}</td>
                        <td class="text-end">€{{ number_format($item->subtotal, 2, ',', '.') }}</td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>

              <div class="d-md-none">
                @foreach($order->items as $item)
                @php
                  $primaryImage = $item->product->images->where('is_primary', true)->first();
                  $imageUrl = $primaryImage ? $primaryImage->image_url : 'assets/imgs/products/default.webp';
                @endphp
                <div class="border mb-3 p-3 product-card-mobile">
                  <div class="d-flex align-items-start gap-3 mb-3">
                    <img src="{{ asset($imageUrl) }}"
                      class="product-thumb rounded flex-shrink-0" width="50">
                    <div class="flex-grow-1">
                      <h3 class="custom-h3 mb-1">{{ $item->name }}</h3>
                      <small class="text-muted">SKU: {{ $item->sku }}</small>
                    </div>
                  </div>

                  <div class="text-center">
                    <div class="mb-2">
                      <label class="form-label small text-muted mb-1">Cantidad</label>
                      <div class="fw-semibold">{{ $item->quantity }}</div>
                    </div>
                    <div class="mb-2">
                      <label class="form-label small text-muted mb-1">Precio Unit.</label>
                      <div class="fw-semibold">€{{ number_format($item->unit_price, 2, ',', '.') }}</div>
                    </div>
                    <div>
                      <label class="form-label small text-muted mb-1">Subtotal</label>
                      <div class="fs-5 fw-semibold">€{{ number_format($item->subtotal, 2, ',', '.') }}</div>
                    </div>
                  </div>
                </div>
                @endforeach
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
                    <label class="form-label">ID</label>
                    <p class="mb-0">{{ $order->user->id }}</p>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Email</label>
                    <p class="mb-0">{{ $order->user->email }}</p>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <p class="mb-0">{{ $order->user->first_name }}</p>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Apellido</label>
                    <p class="mb-0">{{ $order->user->last_name }}</p>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Teléfono</label>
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
                    <p class="mb-0">{{ $order->shippingAddress->address ?? 'N/A' }}</p>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Ciudad</label>
                    <p class="mb-0">{{ $order->shippingAddress->city ?? 'N/A' }}</p>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Código Postal</label>
                    <p class="mb-0">{{ $order->shippingAddress->postal_code ?? 'N/A' }}</p>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Piso, Puerta</label>
                    <p class="mb-0">{{ $order->shippingAddress->floor_door ?? 'N/A' }}</p>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Comunidad Autónoma</label>
                    <p class="mb-0">{{ $order->shippingAddress->autonomous_community ?? 'N/A' }}</p>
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
                <span>Subtotal Productos:</span>
                <span id="subtotalProductos">€{{ number_format($order->subtotal, 2, ',', '.') }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span>IVA (21%):</span>
                <span>€{{ number_format($order->tax, 2, ',', '.') }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span>Envío:</span>
                <span>€{{ number_format($order->shipping_cost, 2, ',', '.') }}</span>
              </div>
              <hr>
              <div class="d-flex justify-content-between fw-bold fs-5">
                <span>Total:</span>
                <span>€{{ number_format($order->total, 2, ',', '.') }}</span>
              </div>
            </div>
          </div>

          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Información de Envío</h2>
            </div>
            <div class="dashboard-card-body">
              <div class="mb-3">
                <label class="form-label fw-semibold">Número de Seguimiento</label>
                <p class="mb-0">
                  <i class="bi bi-box-seam me-1"></i>
                  {{ $order->tracking_number ?? 'No asignado' }}
                </p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Estado de la Orden</label>
                <p class="mb-0">
                  <x-admin.status-badge :status="$order->status" />
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div id="orderViewMessage" class="mt-3"></div>

    </div>
  </main>

  <x-footer />
@endsection
