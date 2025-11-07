@extends('layouts.public')

@section('title', 'Mi Perfil — Barcino Atelier')

@section('content')
<main>
    <section class="parallax-section py-5">
      <div class="container">
        <h1 class="custom-h1 mb-4"><i class="bi bi-person-badge me-2"></i>Perfil de usuario</h1>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div id="profileMessage" class="mb-4"></div>

        <div class="row g-4">
          <div class="col-md-5">
            <div class="card card-bg">
              <div class="card-header custom-header d-flex justify-content-between align-items-center">
                <span>Datos</span>
              </div>

              <div class="card-body custom-content">
                <form id="profileForm" method="POST" action="{{ route('profile.update') }}">
                  @csrf
                  <div class="row g-3">
                    <div class="col-sm-6">
                      <label for="inputFirst" class="form-label">Nombre</label>
                      <input id="inputFirst" name="first_name" class="form-control @error('first_name') is-invalid @enderror" type="text" value="{{ old('first_name', $user->first_name) }}" required>
                      @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="col-sm-6">
                      <label for="inputLast" class="form-label">Apellido</label>
                      <input id="inputLast" name="last_name" class="form-control @error('last_name') is-invalid @enderror" type="text" value="{{ old('last_name', $user->last_name) }}" required>
                      @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="col-12">
                      <label for="inputEmail" class="form-label">Email</label>
                      <input id="inputEmail" name="email" class="form-control @error('email') is-invalid @enderror" type="email" value="{{ old('email', $user->email) }}" required>
                      @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="col-12">
                      <label for="inputPhone" class="form-label">Teléfono <span class="text-muted">(opcional)</span></label>
                      <input id="inputPhone" name="phone" class="form-control @error('phone') is-invalid @enderror" type="text" value="{{ old('phone', $user->phone) }}">
                      @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="d-flex gap-2 mt-3">
                    <button class="custom-btn btn-outline-custom btn-small" type="reset">Restablecer</button>
                    <button id="btnSaveProfile" class="custom-btn btn-primary-custom btn-small" type="submit">
                      Guardar
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <div class="card card-bg mt-4">
              <div class="card-header custom-header">
                <span>Cambiar Contraseña</span>
              </div>
              <div class="card-body custom-content">
                <form id="changePasswordForm" method="POST" action="{{ route('profile.password') }}">
                  @csrf
                  <div class="mb-3">
                    <label for="currentPassword" class="form-label">Contraseña Actual</label>
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="currentPassword" name="current_password"
                      placeholder="Ingrese su contraseña actual" required>
                    @error('current_password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="newPassword" class="form-label">Nueva Contraseña</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="newPassword" name="password"
                      placeholder="Ingrese la nueva contraseña" required
                      minlength="6">
                    <div class="form-text">La contraseña debe tener al menos 6 caracteres</div>
                    @error('password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="confirmPassword" class="form-label">Confirmar Nueva Contraseña</label>
                    <input type="password" class="form-control" id="confirmPassword" name="password_confirmation"
                      placeholder="Confirme la nueva contraseña" required>
                  </div>
                  <div class="d-flex gap-2">
                    <button type="submit" class="custom-btn btn-primary-custom btn-small">
                      <i class="bi bi-key me-1"></i>Cambiar Contraseña
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <div class="col-md-7">
            <div class="card card-bg">
              <div class="card-header custom-header d-flex justify-content-between align-items-center">
                <span>Órdenes de compra</span>
              </div>
              <div class="card-body custom-content">
                <div class="order-history">
                  @forelse($orders as $order)
                    <div class="order-card mb-4 p-3 border rounded">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Orden #{{ $order->order_number }}</h5>
                        <span class="badge
                          @if($order->status === 'Completado') badge-custom-success
                          @elseif($order->status === 'Pendiente') badge-custom-warning
                          @elseif($order->status === 'Cancelado') badge-custom-danger
                          @else badge-custom-info
                          @endif">
                          {{ $order->status }}
                        </span>
                      </div>
                      <p class="text-muted small mb-3">Fecha: {{ $order->created_at->format('d/m/Y') }}</p>

                      <div class="order-products">
                        @foreach($order->items as $item)
                          <div class="row g-2 align-items-start mb-2 pb-2 border-bottom">
                            <div class="col-3">
                              @if($item->product && $item->product->images->isNotEmpty())
                                <img class="img-fluid" src="{{ asset('storage/' . $item->product->images->first()->image_url) }}"
                                  alt="{{ $item->product->name }}">
                              @else
                                <img class="img-fluid" src="{{ asset('storage/imgs/fallback.webp') }}"
                                  alt="Imagen no disponible">
                              @endif
                            </div>
                            <div class="col-9">
                              <div class="small text-muted mb-1">SKU: {{ $item->sku }}</div>
                              <h6 class="mb-1">{{ $item->name }}</h6>
                              <div class="small mb-1">
                                <span>€{{ number_format($item->unit_price, 2, ',', '.') }}</span> × {{ $item->quantity }}
                              </div>
                            </div>
                          </div>
                        @endforeach
                      </div>

                      <div class="mt-3 pt-2 border-top">
                        <div class="d-flex justify-content-between small">
                          <span>Subtotal:</span>
                          <span>€{{ number_format($order->subtotal, 2, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                          <span>Envío:</span>
                          @if($order->shipping_cost > 0)
                            <span>€{{ number_format($order->shipping_cost, 2, ',', '.') }}</span>
                          @else
                            <span class="text-success">Gratuito</span>
                          @endif
                        </div>
                        <div class="d-flex justify-content-between small">
                          <span>Impuestos:</span>
                          <span>€{{ number_format($order->tax, 2, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mt-1 fw-bold">
                          <span>Total:</span>
                          <span>€{{ number_format($order->total, 2, ',', '.') }}</span>
                        </div>
                      </div>
                    </div>
                  @empty
                    <div class="alert alert-info mb-0">
                      Aún no tienes órdenes de compra.
                    </div>
                  @endforelse
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Modal de compra exitosa -->
    @if(session('order_created'))
    <div class="modal fade" id="successPurchaseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content card-bg">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-4">
                        <i class="bi bi-cart-check-fill custom-text-primary custom-icon-large"></i>
                    </div>
                    <h2 class="mb-3 custom-text-primary">¡Compra Exitosa!</h2>
                    <p class="text-muted mb-4">Tu pedido ha sido procesado correctamente y está siendo preparado para el envío.</p>

                    <div class="alert custom-alert mb-4">
                        <h3 class="alert-heading custom-text-primary">Detalles de tu compra</h3>
                        <p class="mb-1">N° de pedido: <span class="custom-bold">{{ session('order_number') }}</span></p>
                        <p class="mb-0">Fecha: <span class="custom-bold">{{ session('order_date') }}</span></p>
                    </div>

                    <p class="small text-muted mb-4">
                        Puedes ver el estado de tu pedido y hacer seguimiento desde tu perfil en cualquier momento.
                    </p>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="custom-btn btn-primary-custom" data-bs-dismiss="modal" onclick="window.location.href='{{ route('home') }}'">
                        <i class="bi bi-house me-2"></i>Volver al inicio
                    </button>
                    <button type="button" class="custom-btn btn-outline-custom" data-bs-dismiss="modal">
                        <i class="bi bi-person me-2"></i>Quedarse en perfil
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
  </main>
@endsection

@if(session('order_created'))
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = new bootstrap.Modal(document.getElementById('successPurchaseModal'));
    modal.show();
});
</script>
@endpush
@endif
