@extends('layouts.public')

@section('title', 'Checkout — Barcino Atelier')

@section('content')
<main class="container py-5">
        <h1 class="custom-h1 mb-4">Checkout</h1>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card shadow-sm h-100 card-bg">
                    <div class="card-body">
                        <h2 class="custom-h2 mb-4">Productos en el carrito</h2>
                        @foreach($cartItems as $item)
                        <div class="row g-3 align-items-start mb-4 pb-3 border-bottom">
                            <div class="col-12 col-sm-5 col-md-4">
                                @if($item->product && $item->product->images->isNotEmpty())
                                    <img class="img-fluid chk-img" src="{{ asset('storage/' . $item->product->images->first()->image_url) }}"
                                        alt="{{ $item->product->name }}">
                                @else
                                    <img class="img-fluid chk-img" src="{{ asset('storage/imgs/fallback.webp') }}"
                                        alt="Imagen no disponible">
                                @endif
                            </div>
                            <div class="col-12 col-sm-7 col-md-8">
                                <div class="small text-muted mb-1">SKU: {{ $item->product->sku }}</div>
                                <h3 class="mb-2 chk-title">{{ $item->product->name }}</h3>
                                <p class="custom-bold mb-2">€{{ number_format($item->unit_price, 2, ',', '.') }}</p>
                                <div class="d-flex align-items-center gap-2">
                                    <label class="form-label m-0 small">Cantidad: {{ $item->quantity }}</label>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex justify-content-between">
                                <span>Subtotal:</span>
                                <span>€{{ number_format($subtotal, 2, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <span>Envío:</span>
                                @if($shipping > 0)
                                    <span>€{{ number_format($shipping, 2, ',', '.') }}</span>
                                @else
                                    <span class="text-success">Gratuito</span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <span>Impuestos (20%):</span>
                                <span>€{{ number_format($tax, 2, ',', '.') }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <p class="custom-bold mb-0">Total:</p>
                                <p class="custom-bold mb-0">€{{ number_format($total, 2, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm checkout-form-card">
                    <div class="card-body">
                        <h2 class="custom-h2 mb-4">Dirección de envío</h2>
                        <form id="checkoutForm" action="{{ route('checkout.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="address" class="form-label">Dirección</label>
                                    <input class="form-control" id="address" name="address" type="text" value="{{ old('address', $user->address ?? '') }}" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="pisoPuerta" class="form-label">Piso, Puerta</label>
                                    <input class="form-control" id="pisoPuerta" name="pisoPuerta" type="text" placeholder="Piso 3, Puerta B">
                                </div>
                                <div class="col-sm-6">
                                    <label for="city" class="form-label">Ciudad</label>
                                    <input class="form-control" id="city" name="city" type="text" value="{{ old('city', $user->city ?? 'Barcelona') }}" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="postalCode" class="form-label">Código Postal</label>
                                    <input class="form-control" id="postalCode" name="postalCode" type="text" value="{{ old('postalCode', $user->postal_code ?? '') }}" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="comunidadAutonoma" class="form-label">Comunidad Autónoma</label>
                                    <select class="form-select" id="comunidadAutonoma" name="comunidadAutonoma" required>
                                        <option value="">Seleccionar comunidad...</option>
                                        <option value="andalucia">Andalucía</option>
                                        <option value="aragon">Aragón</option>
                                        <option value="asturias">Asturias</option>
                                        <option value="baleares">Islas Baleares</option>
                                        <option value="canarias">Islas Canarias</option>
                                        <option value="cantabria">Cantabria</option>
                                        <option value="castilla-la-mancha">Castilla-La Mancha</option>
                                        <option value="castilla-leon">Castilla y León</option>
                                        <option value="cataluna" selected>Cataluña</option>
                                        <option value="ceuta">Ceuta</option>
                                        <option value="extremadura">Extremadura</option>
                                        <option value="galicia">Galicia</option>
                                        <option value="madrid">Comunidad de Madrid</option>
                                        <option value="melilla">Melilla</option>
                                        <option value="murcia">Región de Murcia</option>
                                        <option value="navarra">Navarra</option>
                                        <option value="pais-vasco">País Vasco</option>
                                        <option value="la-rioja">La Rioja</option>
                                        <option value="valencia">Comunidad Valenciana</option>
                                    </select>
                                </div>

                            </div>

                            <hr class="my-4">

                            <h2 class="custom-h2 mt-4 mb-3">Pago</h2>
                            <div class="row g-3">

                                <div class="col-12">
                                    <label class="form-label">Número de Tarjeta</label>
                                    <input type="text" class="form-control" id="cardNumber" name="cardNumber" placeholder="0000 0000 0000 0000" maxlength="19">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Fecha de Vencimiento</label>
                                    <input type="text" class="form-control" id="cardExpiry" name="cardExpiry" placeholder="MM/AA" maxlength="5">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cardCvv" name="cardCvv" placeholder="123" maxlength="4">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Nombre del Titular</label>
                                    <input type="text" class="form-control" id="cardHolder" name="cardHolder" placeholder="Nombre como aparece en la tarjeta" value="{{ old('cardHolder', $user ? $user->first_name . ' ' . $user->last_name : '') }}">
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-grid gap-2 d-sm-flex mt-3 checkout-actions">
                                <button id="payButton" class="custom-btn btn-primary-custom btn-small w-100 w-sm-auto"
                                    type="submit">Pagar</button>
                                <a class="custom-btn btn-outline-custom btn-small w-100 w-sm-auto" href="{{ route('home') }}">Seguir
                                    comprando</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
