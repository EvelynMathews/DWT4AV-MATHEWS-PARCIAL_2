<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderShippingAddress;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    private function getCart()
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
        } else {
            $sessionId = Session::getId();
            $cart = Cart::where('session_id', $sessionId)->first();
        }

        return $cart;
    }

    public function index()
    {
        $cart = $this->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Tu carrito está vacío');
        }

        $cartItems = $cart->items()->with('product.images')->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $shipping = $subtotal > 100 ? 0 : 5;
        $tax = $subtotal * 0.20;
        $total = $subtotal + $shipping + $tax;

        $user = Auth::user();

        return view('public.checkout', compact('cartItems', 'subtotal', 'shipping', 'tax', 'total', 'user'));
    }

    public function store(Request $request)
    {
        // Validar datos de envío
        $validated = $request->validate([
            'address' => 'required|string|max:255',
            'pisoPuerta' => 'nullable|string|max:100',
            'city' => 'required|string|max:100',
            'postalCode' => 'required|string|max:10',
            'comunidadAutonoma' => 'required|string|max:100',
            'cardNumber' => 'nullable|string|max:19',
            'cardExpiry' => 'nullable|string|max:5',
            'cardCvv' => 'nullable|string|max:4',
            'cardHolder' => 'nullable|string|max:255',
        ], [
            'address.required' => 'La dirección es obligatoria',
            'city.required' => 'La ciudad es obligatoria',
            'postalCode.required' => 'El código postal es obligatorio',
            'comunidadAutonoma.required' => 'La comunidad autónoma es obligatoria',
        ]);

        $cart = $this->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Tu carrito está vacío');
        }

        $user = Auth::user();
        $cartItems = $cart->items()->with('product')->get();

        // Calcular totales
        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });
        $shipping = $subtotal > 100 ? 0 : 5;
        $tax = $subtotal * 0.20;
        $total = $subtotal + $shipping + $tax;

        // Crear orden dentro de una transacción
        DB::beginTransaction();

        try {
            // Generar número de orden único
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            // Crear orden
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'customer_name' => $user->first_name . ' ' . $user->last_name,
                'status' => 'Pendiente',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_cost' => $shipping,
                'total' => $total,
            ]);

            // Crear items de la orden
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'sku' => $item->product->sku,
                    'name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->quantity * $item->unit_price,
                ]);

                // Reducir stock del producto
                $product = $item->product;
                $product->stock_quantity -= $item->quantity;
                $product->save();
            }

            // Crear dirección de envío
            OrderShippingAddress::create([
                'order_id' => $order->id,
                'address' => $validated['address'],
                'floor_door' => $validated['pisoPuerta'] ?? null,
                'city' => $validated['city'],
                'postal_code' => $validated['postalCode'],
                'autonomous_community' => $validated['comunidadAutonoma'],
                'country' => 'España',
            ]);

            // Crear registro de pago si hay datos de tarjeta
            if (!empty($validated['cardNumber']) && !empty($validated['cardExpiry'])) {
                $cardLast4 = substr(str_replace(' ', '', $validated['cardNumber']), -4);

                Payment::create([
                    'order_id' => $order->id,
                    'method' => 'Tarjeta',
                    'status' => 'Pendiente',
                    'card_holder' => $validated['cardHolder'] ?? null,
                    'card_last4' => $cardLast4,
                    'card_expiry' => $validated['cardExpiry'],
                ]);
            } else {
                // Crear pago pendiente sin datos de tarjeta
                Payment::create([
                    'order_id' => $order->id,
                    'method' => 'Tarjeta',
                    'status' => 'Pendiente',
                ]);
            }

            // Limpiar carrito
            $cart->items()->delete();
            $cart->delete();

            DB::commit();

            // Pasar datos de la orden para mostrar el modal de éxito
            return redirect()->route('profile')->with([
                'order_created' => true,
                'order_number' => $orderNumber,
                'order_date' => $order->created_at->format('d/m/Y'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Hubo un error al procesar tu pedido. Por favor, inténtalo de nuevo.');
        }
    }
}
