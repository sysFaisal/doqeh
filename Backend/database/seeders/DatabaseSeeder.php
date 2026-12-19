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
            ['Makanan', 'Double Smash Cheeseburger', 'Dua lapis daging sapi panggang, keju cheddar leleh, selada segar, dan saus spesial.', 45000, 25],
            ['Makanan', 'Classic Cheese Smash', 'Patty sapi panggang juicy, keju leleh, acar renyah, dan roti brioche panggang.', 36000, 25],
            ['Makanan', 'Chicken Rice', 'Nasi dengan ayam crispy', 22000, 25],
            ['Makanan', 'Crispy Golden Chicken Box', 'Ayam goreng renyah berbumbu gurih dengan kulit krispi dan daging lembut juicy.', 42000, 20],
            ['Makanan', 'Spicy Tenders & Drumsticks', 'Perpaduan tenders dan paha ayam krispi dengan balutan bumbu pedas gurih.', 48000, 20],
            ['Minuman', 'Es Teh', 'Teh manis dingin', 7000, 50],
            ['Minuman', 'Lemon Tea', 'Teh lemon segar', 10000, 35],
            ['Minuman', 'Sparkling Iced Cola', 'Minuman bersoda dingin menyegarkan dengan es batu kristal.', 15000, 40],
            ['Snack', 'French Fries', 'Kentang goreng renyah keemasan.', 15000, 40],
            ['Snack', 'Loaded Chili Cheese Fries', 'Kentang goreng renyah disajikan dengan saus keju pedas gurih.', 24000, 30],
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

        $customers = User::where('role', 'customer')->get();
        Order::factory()->count(10)->recycle($customers)->create();
    }
}
