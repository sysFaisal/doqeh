<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Cari akun customer
        $customer = User::where('email', 'customer@restoran.test')->first();

        if (!$customer) {
            $this->command->error('User customer tidak ditemukan!');
            return;
        }

        // Cari produk
        $burger = Product::where('name', 'Burger Original')->first();
        $tea = Product::where('name', 'Es Teh')->first();

        if (!$burger || !$tea) {
            $this->command->error('Produk tidak ditemukan!');
            return;
        }

        // Buat pesanan
        $order = Order::updateOrCreate(
            ['order_number' => 'ORD-EXAMPLE-001'],
            [
                'user_id' => $customer->id,
                'pickup_code' => 'PKP001',
                'total_price' => ($burger->price * 1) + ($tea->price * 2),
                'order_status' => 'pending',
                'ordered_at' => now(),
            ]
        );

        // Buat detail pesanan
        $order->orderItems()->delete();

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $burger->id,
            'quantity' => 1,
            'price' => $burger->price,
            'subtotal' => $burger->price * 1,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $tea->id,
            'quantity' => 2,
            'price' => $tea->price,
            'subtotal' => $tea->price * 2,
        ]);

        // Buat pembayaran
        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'payment_method' => 'qris',
                'amount' => $order->total_price,
                'payment_status' => 'pending',
            ]
        );
    }
}
