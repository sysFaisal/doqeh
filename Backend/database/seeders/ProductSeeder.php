<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $makanan = Category::where('name', 'Makanan')->firstOrFail();
        $minuman = Category::where('name', 'Minuman')->firstOrFail();
        $snack = Category::where('name', 'Snack')->firstOrFail();

        $products = [
            [
                'category_id' => $makanan->id,
                'name' => 'Burger Original',
                'description' => 'Burger daging sapi',
                'price' => 25000,
                'stock' => 30
            ],
            [
                'category_id' => $makanan->id,
                'name' => 'Chicken Rice',
                'description' => 'Nasi dengan ayam crispy',
                'price' => 22000,
                'stock' => 25
            ],
            [
                'category_id' => $minuman->id,
                'name' => 'Es Teh',
                'description' => 'Teh manis dingin',
                'price' => 7000,
                'stock' => 50
            ],
            [
                'category_id' => $minuman->id,
                'name' => 'Lemon Tea',
                'description' => 'Teh lemon segar',
                'price' => 10000,
                'stock' => 35
            ],
            [
                'category_id' => $snack->id,
                'name' => 'French Fries',
                'description' => 'Kentang goreng',
                'price' => 15000,
                'stock' => 40
            ]
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                array_merge($product, [
                    'is_available' => true
                ])
            );
        }
    }
}