<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');

        $orders = Order::with(['user', 'items.product.images']);

        if ($search) {
            $orders = $orders->where(function($query) use ($search) {
                $query->where('order_number', 'LIKE', "%{$search}%")
                      ->orWhere('customer_name', 'LIKE', "%{$search}%");
            });
        }

        $orders = $orders->orderBy('created_at', 'desc')->get();

        return view('admin.orders', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('status', 'Activo')->orderBy('first_name')->get();
        $products = \App\Models\Product::with('images')->where('status', 'Activo')->orderBy('name')->get();
        return view('admin.order-new', compact('users', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'order_number' => 'required|string|unique:orders,order_number',
            'customer_name' => 'required|string|max:255',
            'status' => 'required|in:Pendiente,Procesando,Completada,Cancelada',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'tracking_number' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'floor_door' => 'nullable|string|max:100',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'autonomous_community' => 'required|string|max:100',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        $order = Order::create([
            'user_id' => $validated['user_id'],
            'order_number' => $validated['order_number'],
            'customer_name' => $validated['customer_name'],
            'status' => $validated['status'],
            'subtotal' => $validated['subtotal'],
            'tax' => $validated['tax'] ?? 0,
            'shipping_cost' => $validated['shipping_cost'] ?? 0,
            'total' => $validated['total'],
            'tracking_number' => $validated['tracking_number'],
        ]);

        $order->shippingAddress()->create([
            'address' => $validated['address'],
            'floor_door' => $validated['floor_door'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'],
            'autonomous_community' => $validated['autonomous_community'],
        ]);

        foreach ($validated['products'] as $productData) {
            $product = \App\Models\Product::findOrFail($productData['product_id']);

            $order->items()->create([
                'product_id' => $productData['product_id'],
                'sku' => $product->sku,
                'name' => $product->name,
                'quantity' => $productData['quantity'],
                'unit_price' => $productData['unit_price'],
                'subtotal' => $productData['unit_price'] * $productData['quantity'],
            ]);
        }

        return redirect()->route('admin.orders.index')->with('success', 'Orden creada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::with(['user', 'items.product.images', 'shippingAddress'])->findOrFail($id);
        return view('admin.order-view', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $order = Order::with(['user', 'items.product.images', 'shippingAddress'])->findOrFail($id);
        $users = User::where('status', 'Activo')->orderBy('first_name')->get();
        $products = \App\Models\Product::with('images')->where('status', 'Activo')->orderBy('name')->get();
        return view('admin.order-edit', compact('order', 'users', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:Pendiente,Procesando,Completada,Cancelada',
            'tracking_number' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'floor_door' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'autonomous_community' => 'nullable|string|max:100',
        ]);

        $order->update([
            'status' => $validated['status'],
            'tracking_number' => $validated['tracking_number'],
        ]);

        if ($validated['address'] || $validated['city'] || $validated['postal_code'] || $validated['autonomous_community']) {
            $order->shippingAddress()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'address' => $validated['address'] ?? '',
                    'floor_door' => $validated['floor_door'],
                    'city' => $validated['city'] ?? '',
                    'postal_code' => $validated['postal_code'] ?? '',
                    'autonomous_community' => $validated['autonomous_community'] ?? '',
                ]
            );
        }

        return redirect()->route('admin.orders.index')->with('success', 'Orden actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Orden eliminada exitosamente');
    }

    /**
     * Add an item to an order
     */
    public function addItem(Request $request, string $orderId)
    {
        $order = Order::findOrFail($orderId);

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = \App\Models\Product::findOrFail($validated['product_id']);

        $existingItem = $order->items()->where('product_id', $product->id)->first();

        if ($existingItem) {
            $existingItem->quantity += $validated['quantity'];
            $existingItem->subtotal = $existingItem->quantity * $existingItem->unit_price;
            $existingItem->save();
        } else {
            $order->items()->create([
                'product_id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'quantity' => $validated['quantity'],
                'unit_price' => $product->price,
                'subtotal' => $product->price * $validated['quantity'],
            ]);
        }

        $this->recalculateOrderTotal($order);

        $order->refresh();
        $order->load('items.product.images');

        return response()->json([
            'success' => true,
            'message' => 'Producto agregado exitosamente',
            'order' => $order
        ]);
    }

    /**
     * Update quantity of an order item
     */
    public function updateItemQuantity(Request $request, string $orderId, string $itemId)
    {
        $order = Order::findOrFail($orderId);
        $item = $order->items()->findOrFail($itemId);

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $item->quantity = $validated['quantity'];
        $item->subtotal = $item->quantity * $item->unit_price;
        $item->save();

        $this->recalculateOrderTotal($order);

        return response()->json([
            'success' => true,
            'message' => 'Cantidad actualizada exitosamente',
            'item' => $item,
            'order' => $order->fresh()
        ]);
    }

    /**
     * Remove an item from an order
     */
    public function destroyItem(string $orderId, string $itemId)
    {
        $order = Order::findOrFail($orderId);
        $item = $order->items()->findOrFail($itemId);

        $item->delete();

        $this->recalculateOrderTotal($order);

        return response()->json(['success' => true, 'message' => 'Producto eliminado exitosamente']);
    }

    /**
     * Recalculate order total based on items
     */
    private function recalculateOrderTotal(Order $order)
    {
        $subtotal = $order->items()->sum('subtotal');
        $tax = $order->tax ?? 0;
        $shippingCost = $order->shipping_cost ?? 0;
        $total = $subtotal + $tax + $shippingCost;

        $order->update([
            'subtotal' => $subtotal,
            'total' => $total,
        ]);
    }
}
