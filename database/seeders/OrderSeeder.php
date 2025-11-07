<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();
        $products = Product::all();

        if ($customers->isEmpty() || $products->isEmpty()) {
            $this->command->warn('No hay usuarios customer o productos disponibles para crear órdenes.');
            return;
        }

        foreach ($customers as $customer) {
            $ordersCount = rand(1, 3);

            for ($i = 0; $i < $ordersCount; $i++) {
                $itemsCount = rand(1, 4);
                $subtotal = 0;
                $orderProducts = [];
                for ($j = 0; $j < $itemsCount; $j++) {
                    $product = $products->random();
                    $quantity = rand(1, 3);
                    $price = $product->price;

                    $orderProducts[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'price' => $price,
                    ];

                    $subtotal += ($price * $quantity);
                }

                $tax = $subtotal * 0.21;
                $shippingCost = $subtotal > 100 ? 0 : 10;
                $total = $subtotal + $tax + $shippingCost;
                $order = Order::create([
                    'user_id' => $customer->id,
                    'order_number' => 'OR-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
                    'customer_name' => $customer->first_name . ' ' . $customer->last_name,
                    'status' => $this->randomStatus(),
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'shipping_cost' => $shippingCost,
                    'total' => $total,
                    'tracking_number' => 'TRK-' . strtoupper(substr(md5(rand()), 0, 10)),
                    'created_at' => now()->subDays(rand(1, 90)),
                ]);

                foreach ($orderProducts as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'sku' => $item['product']->sku,
                        'name' => $item['product']->name,
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['price'],
                        'subtotal' => $item['price'] * $item['quantity'],
                    ]);
                }
            }
        }

        $this->command->info('Órdenes creadas exitosamente!');
    }

    private function randomStatus(): string
    {
        $statuses = ['Pendiente', 'Procesando', 'Completada', 'Cancelada'];
        return $statuses[array_rand($statuses)];
    }
}
