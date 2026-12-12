<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@restoran.test'],
            ['name' => 'Administrator', 'password' => 'password', 'role' => 'admin'],
        );

        User::updateOrCreate(
            ['email' => 'customer@restoran.test'],
            ['name' => 'Pelanggan', 'password' => 'password', 'role' => 'customer'],
        );

        $categories = [
            'Makanan' => 'Kategori makanan utama',
            'Minuman' => 'Kategori minuman',
            'Snack' => 'Kategori makanan ringan',
        ];

        foreach ($categories as $name => $description) {
            Category::updateOrCreate(['name' => $name], ['description' => $description]);
        }

        $products = [
            ['Makanan', 'Burger Original', 'Burger daging sapi', 25000, 30],
            ['Makanan', 'Chicken Rice', 'Nasi dengan ayam crispy', 22000, 25],
            ['Minuman', 'Es Teh', 'Teh manis dingin', 7000, 50],
            ['Minuman', 'Lemon Tea', 'Teh lemon segar', 10000, 35],
            ['Snack', 'French Fries', 'Kentang goreng', 15000, 40],
        ];

        foreach ($products as [$categoryName, $name, $description, $price, $stock]) {
            Product::updateOrCreate(
                ['name' => $name],
                [
                    'category_id' => Category::where('name', $categoryName)->value('id'),
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'is_available' => true,
                ],
            );
        }

        User::factory()->count(5)->create();
        Product::factory()->count(20)->create();
        Order::factory()->count(10)->create();
    }
}
