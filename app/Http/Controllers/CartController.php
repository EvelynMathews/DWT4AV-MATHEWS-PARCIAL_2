<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    private function getCart()
    {
        if (Auth::guard('web')->check()) {
            $cart = Cart::firstOrCreate(
                ['user_id' => Auth::guard('web')->id()],
                ['expires_at' => now()->addDays(30)]
            );
        } else {
            $sessionId = Session::getId();
            $cart = Cart::firstOrCreate(
                ['user_id' => null, 'session_id' => $sessionId],
                ['expires_at' => now()->addDays(7)]
            );
        }

        return $cart;
    }

    public function index()
    {
        $cart = $this->getCart();
        $cartItems = $cart->items()->with('product.images')->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $shipping = $subtotal > 100 ? 0 : 5;
        $tax = $subtotal * 0.20;
        $total = $subtotal + $shipping + $tax;

        return view('public.cart', compact('cartItems', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $cart = $this->getCart();

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->input('quantity', 1);
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => $request->input('quantity', 1),
                'unit_price' => $product->price,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Producto agregado al carrito',
                'cartCount' => $cart->items()->sum('quantity')
            ]);
        }

        return back()->with('success', 'Producto agregado al carrito');
    }

    public function update(Request $request, $itemId)
    {
        $cart = $this->getCart();
        $cartItem = CartItem::where('id', $itemId)
            ->where('cart_id', $cart->id)
            ->firstOrFail();

        $quantity = $request->input('quantity', 1);

        if ($quantity <= 0) {
            $cartItem->delete();
        } else {
            $cartItem->quantity = $quantity;
            $cartItem->save();
        }

        return response()->json([
            'success' => true,
            'cartCount' => $cart->items()->sum('quantity')
        ]);
    }

    public function remove($itemId)
    {
        $cart = $this->getCart();
        $cartItem = CartItem::where('id', $itemId)
            ->where('cart_id', $cart->id)
            ->firstOrFail();

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado del carrito',
            'cartCount' => $cart->items()->sum('quantity')
        ]);
    }

    public function count()
    {
        $cart = $this->getCart();
        return response()->json([
            'count' => $cart->items()->sum('quantity')
        ]);
    }
}
