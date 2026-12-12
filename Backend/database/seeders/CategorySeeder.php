<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan',
                'description' => 'Kategori makanan utama'
            ],
            [
                'name' => 'Minuman',
                'description' => 'Kategori minuman'
            ],
            [
                'name' => 'Snack',
                'description' => 'Kategori makanan ringan'
            ]
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}