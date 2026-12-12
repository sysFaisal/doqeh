<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_number' => 'ORD-'.fake()->unique()->numerify('######'),
            'pickup_code' => 'PKP'.fake()->unique()->numerify('####'),
            'total_price' => 0,
            'order_status' => fake()->randomElement([
                'pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled',
            ]),
            'ordered_at' => fake()->dateTimeBetween('-7 days'),
            'pickup_at' => fake()->optional()->dateTimeBetween('-3 days', '+3 days'),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Order $order) {
            $total = 0;

            foreach (Product::inRandomOrder()->take(fake()->numberBetween(1, 3))->get() as $product) {
                $quantity = fake()->numberBetween(1, 3);
                $subtotal = $product->price * $quantity;
                $total += $subtotal;

                OrderItem::factory()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update(['total_price' => $total]);

            Payment::factory()->create([
                'order_id' => $order->id,
                'amount' => $total,
            ]);
        });
    }
}
