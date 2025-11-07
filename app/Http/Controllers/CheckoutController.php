<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
}
