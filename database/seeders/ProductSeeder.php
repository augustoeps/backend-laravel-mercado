<?php

namespace Database\Seeders;
use App\Models\Product;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Product::create([
        'name' => 'Manzana',
        'description' => 'Manzana roja fresca',
        'price' => 0.5,
        'image' => 'https://placeimg.dev/150',
        'stock' => 100
    ]);

    Product::create([
        'name' => 'Pan',
        'description' => 'Pan integral',
        'price' => 1.2,
        'image' => 'https://placeimg.dev/150',
        'stock' => 50
    ]);
    }
}
