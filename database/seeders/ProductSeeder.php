<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Classic Leather Jacket',
            'description' => 'A timeless classic for any wardrobe.',
            'price' => 199.99,
            'image_path' => 'images/jacket1.jpg', // Placeholder
        ]);

        Product::create([
            'name' => 'Winter Parka',
            'description' => 'Stay warm in the coldest conditions.',
            'price' => 249.99,
            'image_path' => 'images/jacket2.jpg', // Placeholder
        ]);
        
        Product::create([
            'name' => 'Denim Jacket',
            'description' => 'Casual and stylish denim jacket.',
            'price' => 89.99,
            'image_path' => 'images/jacket3.jpg', // Placeholder
        ]);
    }
}
