<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::firstWhere('name', 'Electronics');
        $clothing = Category::firstWhere('name', 'Clothing');
        $food = Category::firstWhere('name', 'Food');

        $products = [
            ['name' => 'Wireless Headphones', 'category_id' => $electronics->id, 'price' => 59.99, 'stock' => 150],
            ['name' => '4K Monitor',          'category_id' => $electronics->id, 'price' => 349.00, 'stock' => 40],
            ['name' => 'Mechanical Keyboard',  'category_id' => $electronics->id, 'price' => 89.95, 'stock' => 75],
            ['name' => 'USB-C Hub',            'category_id' => $electronics->id, 'price' => 29.99, 'stock' => 200],
            ['name' => 'Cotton T-Shirt',       'category_id' => $clothing->id,    'price' => 19.99, 'stock' => 300],
            ['name' => 'Denim Jeans',          'category_id' => $clothing->id,    'price' => 49.95, 'stock' => 120],
            ['name' => 'Running Shoes',        'category_id' => $clothing->id,    'price' => 79.00, 'stock' => 85],
            ['name' => 'Organic Coffee Beans', 'category_id' => $food->id,        'price' => 14.50, 'stock' => 500],
            ['name' => 'Dark Chocolate Bar',   'category_id' => $food->id,        'price' => 3.99,  'stock' => 1000],
            ['name' => 'Extra Virgin Olive Oil','category_id' => $food->id,       'price' => 12.75, 'stock' => 250],
            ['name' => 'Basmati Rice 1kg',     'category_id' => $food->id,        'price' => 5.49,  'stock' => 400],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
