@extends('layouts.admin')

@section('title', 'Órdenes — Admin')

@section('active-orders', 'active')

@section('content')
<main class="py-4">
    <div class="container">

      <!-- Breadcrumb -->
      <x-admin.breadcrumb :items="[
        ['url' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['label' => 'Órdenes', 'active' => true]
      ]" />

      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 mb-4">
        <div>
          <h1 class="custom-h1 mb-1">Órdenes</h1>
          <p class="text-muted mb-0">Gestioná las órdenes de compra: ver detalles, actualizar estado y seguimiento</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.orders.create') }}" class="custom-btn btn-primary-custom btn-small">
            <i class="bi bi-plus-lg me-1"></i>Nueva orden
          </a>
        </div>
      </div>

      <div class="dashboard-card mb-4">
        <div class="dashboard-card-header flex-wrap">
          <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-funnel"></i>
              <span class="small text-muted">Estado: Todos</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('admin.orders.index') }}" id="searchFormOrders">
              <div class="input-group input-group-sm">
                <input
                  class="form-control"
                  type="search"
                  name="search"
                  id="searchInput"
                  value="{{ request('search') }}"
                  placeholder="Buscar orden, cliente…">
                <button type="submit" class="input-group-text bg-transparent" style="cursor: pointer; border: none;">
                  <i class="bi bi-search"></i>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="dashboard-card">
        <div class="dashboard-card-header">
          <h2 class="custom-h2">Listado de Órdenes</h2>
        </div>

        <div class="dashboard-card-body table-container">
          <div class="table-responsive">
            <table class="table table-hover mb-0 orders-table">
              <thead>
                <tr>
                  <th>Orden</th>
                  <th class="mobile-hidden">Cliente</th>
                  <th class="mobile-hidden">Fecha</th>
                  <th class="mobile-hidden">Total</th>
                  <th class="mobile-hidden">Estado</th>
                  <th class="actions-cell">Acciones</th>
                </tr>
              </thead>
              <tbody>
                @forelse($orders as $order)
                <tr>
                  <td>
                    <div class="d-flex flex-column">
                      <span class="fw-semibold">{{ $order->order_number }}</span>
                      <small class="text-muted">{{ $order->items->count() }} {{ $order->items->count() === 1 ? 'producto' : 'productos' }}</small>
                    </div>
                  </td>
                  <td class="mobile-hidden">{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                  <td class="mobile-hidden">{{ $order->created_at->format('d/m/Y') }}</td>
                  <td class="mobile-hidden">€{{ number_format($order->total, 2, ',', '.') }}</td>
                  <td class="mobile-hidden">
                    <x-admin.status-badge :status="$order->status" />
                  </td>
                  <td class="actions-cell">
                    <div class="btn-group btn-group-sm">
                      <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-light-custom"><i
                          class="bi bi-eye"></i></a>
                      <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-light-custom"><i
                          class="bi bi-pencil"></i></a>
                      <button class="btn btn-light-custom btn-delete-order" data-order-id="{{ $order->id }}" data-bs-toggle="modal" data-bs-target="#modalDeleteOrder"><i
                          class="bi bi-trash3"></i></button>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center py-4">
                    <p class="text-muted mb-0">No hay órdenes registradas</p>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <form id="deleteOrderForm" method="POST" class="d-none">
        @csrf
        @method('DELETE')
      </form>

      <x-admin.modal-confirm
        id="modalDeleteOrder"
        title="Eliminar orden"
        message="¿Seguro que querés eliminar esta orden?"
        warning="Esta acción eliminará la orden. Los datos se mantendrán por motivos de auditoría."
      />

    </div>
  </main>

  <x-footer />

  <script src="{{ asset('js/admin-search.js') }}"></script>
@endsection
