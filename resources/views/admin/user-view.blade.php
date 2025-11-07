@extends('layouts.admin')

@section('title', 'Ver Usuario — Admin')

@section('active-users', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <!-- Breadcrumb -->
      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['url' => route('admin.users.index'), 'label' => 'Usuarios'],
        ['label' => 'Ver Usuario', 'active' => true]
      ]" />

      <!-- Encabezado -->
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">{{ $user->first_name }} {{ $user->last_name }}</h1>
          <p class="text-muted mb-0">Información del usuario y historial de compras</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.users.edit', $user->id) }}" class="custom-btn btn-primary-custom btn-small">
            <i class="bi bi-pencil me-1"></i>Editar usuario
          </a>
          <a href="{{ route('admin.users.index') }}" class="btn btn-light-custom btn-small">
            <i class="bi bi-arrow-left me-1"></i>Volver
          </a>
        </div>
      </div>

      <div class="row">
        <!-- Información del usuario -->
        <div class="col-lg-8">
          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Información Personal</h2>
              <x-admin.status-badge :status="$user->status" />
            </div>
            <div class="dashboard-card-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Nombre</label>
                  <p class="mb-0">{{ $user->first_name }}</p>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Apellido</label>
                  <p class="mb-0">{{ $user->last_name }}</p>
                </div>
                <div class="col-12 mb-3">
                  <label class="form-label fw-semibold">Email</label>
                  <p class="mb-0">{{ $user->email }}</p>
                </div>
                @if($user->phone)
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Teléfono</label>
                  <p class="mb-0">{{ $user->phone }}</p>
                </div>
                @endif
                @if($user->date_of_birth)
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Fecha de Nacimiento</label>
                  <p class="mb-0">{{ \Carbon\Carbon::parse($user->date_of_birth)->format('d M Y') }}</p>
                </div>
                @endif
                @if($user->shipping_address)
                <div class="col-12 mb-3">
                  <label class="form-label fw-semibold">Dirección de Envío</label>
                  <p class="mb-0">{{ $user->shipping_address }}</p>
                </div>
                @endif
                @if($user->billing_address)
                <div class="col-12 mb-3">
                  <label class="form-label fw-semibold">Dirección de Facturación</label>
                  <p class="mb-0">{{ $user->billing_address }}</p>
                </div>
                @endif
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Rol</label>
                  <p class="mb-0">
                    <span class="badge badge-custom-{{ $user->role === 'admin' ? 'primary' : 'secondary' }}">
                      {{ ucfirst($user->role) }}
                    </span>
                  </p>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Tipo de Usuario</label>
                  <p class="mb-0">
                    <span class="badge badge-custom-warning">{{ $user->user_type ?? 'Cliente' }}</span>
                  </p>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Estado</label>
                  <p class="mb-0">
                    <x-admin.status-badge :status="$user->status" />
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Historial de compras del usuario -->
          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Historial de Compras</h2>
            </div>
            <div class="dashboard-card-body table-container">
              <div class="table-responsive">
                <table class="table table-hover mb-0 product-table">
                  <thead>
                    <tr>
                      <th>Orden</th>
                      <th class="mobile-hidden">Fecha</th>
                      <th class="mobile-hidden">Productos</th>
                      <th class="mobile-hidden">Total</th>
                      <th class="mobile-hidden">Estado</th>
                      <th class="actions-cell">Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($user->orders as $order)
                    {{--
                      Acá uso pluck(https://laravel.com/docs/12.x/collections#method-pluck), pluck('name') para poder extraer
                      solo los nombres de los productos de la orden y después los uno con join(' + ') para mostrarlos en una sola línea.
                      Uso el campo name que se guarda directo en order_items, no el nombre del producto relacionado (product.name),
                      porque si después el admin cambia el nombre de un producto en el catálogo, las órdenes viejas tienen que mantener
                      el nombre que tenían cuando el cliente compró. Es como una captura de cómo estaba el producto en ese momento.
                      Lo mismo para el precio,subtotal,etc. todo queda freezado en la orden para mantener el historial.
                    --}}
                    <tr>
                      <td>
                        <div class="d-flex flex-column">
                          <span class="fw-semibold">{{ $order->order_number }}</span>
                          <small class="text-muted">
                            {{ $order->items->take(2)->pluck('name')->join(' + ') }}
                            @if($order->items->count() > 2)
                              + {{ $order->items->count() - 2 }} más
                            @endif
                          </small>
                        </div>
                      </td>
                      <td class="mobile-hidden">{{ $order->created_at->format('d M Y') }}</td>
                      <td class="mobile-hidden">{{ $order->items->count() }} {{ $order->items->count() === 1 ? 'producto' : 'productos' }}</td>
                      <td class="mobile-hidden">€{{ number_format($order->total, 2, ',', '.') }}</td>
                      <td class="mobile-hidden">
                        <x-admin.status-badge :status="$order->status" />
                      </td>
                      <td class="actions-cell">
                        <div class="btn-group btn-group-sm">
                          <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-light-custom" title="Ver orden"><i
                              class="bi bi-eye"></i></a>
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="6" class="text-center py-4">
                        <p class="text-muted mb-0">Este usuario no tiene órdenes registradas</p>
                      </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>

              @if($user->orders->count() > 0)
              <!-- Paginación para compras -->
              <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center gap-3 mt-3 mb-3">
                <p class="text-muted small mb-0 ms-2">Mostrando {{ $user->orders->count() }} {{ $user->orders->count() === 1 ? 'compra' : 'compras' }}</p>
              </div>
              @endif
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
                <label class="form-label fw-semibold">Fecha de Registro</label>
                <p class="mb-0">{{ $user->created_at->format('d M Y') }}</p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Última Actualización</label>
                <p class="mb-0">{{ $user->updated_at->format('d M Y') }}</p>
              </div>
            </div>
          </div>

          <!-- Estadísticas del usuario -->
          <div class="dashboard-card mb-4">
            <div class="dashboard-card-header">
              <h2 class="custom-h2">Estadísticas</h2>
            </div>
            <div class="dashboard-card-body">
              <div class="mb-3">
                <label class="form-label fw-semibold">Total de Compras</label>
                <p class="mb-0">
                  <span class="badge badge-custom-success">{{ $user->orders->count() }} {{ $user->orders->count() === 1 ? 'orden' : 'órdenes' }}</span>
                </p>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Dinero Gastado</label>
                <p class="mb-0 fs-5 fw-bold text-success">€{{ number_format($user->orders->sum('total'), 2, ',', '.') }}</p>
              </div>
              @if($user->orders->count() > 0)
              <div class="mb-3">
                <label class="form-label fw-semibold">Compra Promedio</label>
                <p class="mb-0">€{{ number_format($user->orders->avg('total'), 2, ',', '.') }}</p>
              </div>
              @endif
              <div class="mb-3">
                <label class="form-label fw-semibold">Fecha de Registro</label>
                <p class="mb-0">{{ $user->created_at->format('d M Y') }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </main>

  <x-footer />
@endsection
