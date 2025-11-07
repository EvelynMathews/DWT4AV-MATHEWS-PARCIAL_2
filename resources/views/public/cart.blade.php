@extends('layouts.public')

@section('title', 'Carrito — Barcino Atelier')

@section('content')
<section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="custom-h1 mb-4">Tu Carrito de Compras</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Carrito</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            @if($cartItems->isEmpty())
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="bi bi-cart-x fs-1 d-block mb-3"></i>
                            <h3>Tu carrito está vacío</h3>
                            <p class="mb-3">Agrega productos para comenzar tu compra</p>
                            <a href="{{ route('products') }}" class="custom-btn btn-primary-custom">Ver Productos</a>
                        </div>
                    </div>
                </div>
            @else
            <div class="row">
                <div class="col-lg-8">
                    @foreach($cartItems as $item)
                    <div class="card shadow-sm mb-4 card-bg" data-item-id="{{ $item->id }}">
                        <div class="card-body">
                            <div class="cart-item">
                                <div class="row align-items-center">
                                    <div class="col-md-3 cart-item-image">
                                        @if($item->product && $item->product->images->isNotEmpty())
                                            <img src="{{ asset('storage/' . $item->product->images->first()->image_url) }}"
                                                alt="{{ $item->product->name }}" class="img-fluid rounded">
                                        @else
                                            <img src="{{ asset('storage/imgs/fallback.webp') }}"
                                                alt="Imagen no disponible" class="img-fluid rounded">
                                        @endif
                                    </div>
                                    <div class="col-md-5 cart-item-details">
                                        <h2 class="custom-h2">{{ $item->product->name }}</h2>
                                        <p class="text-muted mb-1">{{ $item->product->short_description }}</p>
                                        <p class="custom-bold mb-0">€{{ number_format($item->unit_price, 2, ',', '.') }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="cart-controls d-flex align-items-center gap-2">
                                            <div class="quantity-controls d-flex align-items-center">
                                                <button class="custom-btn btn-outline-custom btn-small btn-decrease" data-item-id="{{ $item->id }}">
                                                    <i class="bi bi-dash"></i>
                                                </button>
                                                <span class="mx-2 item-quantity">{{ $item->quantity }}</span>
                                                <button class="custom-btn btn-outline-custom btn-small btn-increase" data-item-id="{{ $item->id }}">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </div>
                                            <button class="custom-btn btn-outline-custom btn-small btn-remove" data-item-id="{{ $item->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h2 class="custom-h2 mb-4">Resumen del Pedido</h2>

                            <div class="mb-3" id="order-summary-items">
                                @foreach($cartItems as $item)
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                                    <span>€{{ number_format($item->unit_price * $item->quantity, 2, ',', '.') }}</span>
                                </div>
                                @endforeach
                                <hr class="my-2">
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span id="subtotal-amount">€{{ number_format($subtotal, 2, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Envío</span>
                                @if($shipping > 0)
                                    <span id="shipping-amount">€{{ number_format($shipping, 2, ',', '.') }}</span>
                                @else
                                    <span class="text-success" id="shipping-amount">Gratuito</span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Impuestos (20%)</span>
                                <span id="tax-amount">€{{ number_format($tax, 2, ',', '.') }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <p class="custom-bold mb-0">Total</p>
                                <p class="custom-bold mb-0" id="total-amount">€{{ number_format($total, 2, ',', '.') }}</p>
                            </div>

                            <div class="d-grid gap-2">
                                <a href="{{ route('checkout') }}" class="custom-btn btn-primary-custom btn-small">Proceder al
                                    Pago</a>
                                <a href="{{ route('products') }}" class="custom-btn btn-outline-custom btn-small">Continuar
                                    Comprando</a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Modal de confirmación para eliminar producto -->
    <div class="modal fade" id="modalDeleteCartItem" tabindex="-1" aria-labelledby="modalDeleteCartItemLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content card-bg">
                <div class="modal-header border-0">
                    <h3 class="modal-title" id="modalDeleteCartItemLabel">Eliminar producto del carrito</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p>¿Seguro que querés eliminar este producto del carrito?</p>
                </div>
                <div class="modal-footer border-0">
                    <button class="btn btn-light-custom" data-bs-dismiss="modal">Cancelar</button>
                    <button class="custom-btn btn-secondary-custom" id="confirmModalDeleteCartItem">Eliminar</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        let itemIdToDelete = null;
        const modal = new bootstrap.Modal(document.getElementById('modalDeleteCartItem'));
        const confirmButton = document.getElementById('confirmModalDeleteCartItem');

        const updateCart = async (itemId, action) => {
            const itemCard = document.querySelector(`[data-item-id="${itemId}"]`);
            const quantitySpan = itemCard.querySelector('.item-quantity');
            let currentQuantity = parseInt(quantitySpan.textContent);

            if (action === 'increase') {
                currentQuantity++;
            } else if (action === 'decrease') {
                currentQuantity--;
            }

            if (currentQuantity <= 0) {
                itemIdToDelete = itemId;
                modal.show();
                return;
            }

            try {
                const response = await fetch(`/cart/update/${itemId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ quantity: currentQuantity })
                });

                if (response.ok) {
                    const data = await response.json();
                    updateCartBadge(data.cartCount);
                    location.reload();
                }
            } catch (error) {
                console.error('Error al actualizar el carrito:', error);
            }
        };

        const removeItem = async (itemId) => {
            try {
                const response = await fetch(`/cart/remove/${itemId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    updateCartBadge(data.cartCount);
                    location.reload();
                }
            } catch (error) {
                console.error('Error al eliminar del carrito:', error);
            }
        };

        const updateCartBadge = (count) => {
            const badge = document.querySelector('.custom-badge');
            if (badge) {
                badge.textContent = count;
            }
        };

        confirmButton.addEventListener('click', async () => {
            if (itemIdToDelete) {
                modal.hide();
                await removeItem(itemIdToDelete);
                itemIdToDelete = null;
            }
        });

        document.querySelectorAll('.btn-increase').forEach(btn => {
            btn.addEventListener('click', () => {
                updateCart(btn.dataset.itemId, 'increase');
            });
        });

        document.querySelectorAll('.btn-decrease').forEach(btn => {
            btn.addEventListener('click', () => {
                updateCart(btn.dataset.itemId, 'decrease');
            });
        });

        document.querySelectorAll('.btn-remove').forEach(btn => {
            btn.addEventListener('click', () => {
                itemIdToDelete = btn.dataset.itemId;
                modal.show();
            });
        });
    });
    </script>
    @endpush
@endsection
