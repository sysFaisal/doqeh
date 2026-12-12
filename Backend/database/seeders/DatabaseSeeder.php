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
        // Data contoh tetap (dipakai OrderSeeder).
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
        ]);

        // Data demo tambahan dari factory.
        User::factory()->count(5)->create();
        Category::factory()->count(4)->create();
        Product::factory()->count(20)->create();
        Order::factory()->count(10)->create();
    }
}
