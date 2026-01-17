<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop', 'sku' => 'LAP001', 'price' => 999.99, 'stock' => 10],
            ['name' => 'Mouse', 'sku' => 'MOU001', 'price' => 19.99, 'stock' => 50],
            ['name' => 'Keyboard', 'sku' => 'KEY001', 'price' => 49.99, 'stock' => 30],
            ['name' => 'Monitor', 'sku' => 'MON001', 'price' => 199.99, 'stock' => 15],
            ['name' => 'Headphones', 'sku' => 'HEA001', 'price' => 79.99, 'stock' => 25],
            ['name' => 'Phone', 'sku' => 'PHO001', 'price' => 599.99, 'stock' => 20],
            ['name' => 'Tablet', 'sku' => 'TAB001', 'price' => 299.99, 'stock' => 12],
            ['name' => 'Printer', 'sku' => 'PRI001', 'price' => 149.99, 'stock' => 8],
            ['name' => 'Router', 'sku' => 'ROU001', 'price' => 89.99, 'stock' => 18],
            ['name' => 'Webcam', 'sku' => 'WEB001', 'price' => 39.99, 'stock' => 40],
            ['name' => 'Speaker', 'sku' => 'SPE001', 'price' => 59.99, 'stock' => 22],
            ['name' => 'Hard Drive', 'sku' => 'HAR001', 'price' => 79.99, 'stock' => 14],
            ['name' => 'USB Drive', 'sku' => 'USB001', 'price' => 14.99, 'stock' => 60],
            ['name' => 'Charger', 'sku' => 'CHA001', 'price' => 24.99, 'stock' => 35],
            ['name' => 'Case', 'sku' => 'CAS001', 'price' => 34.99, 'stock' => 28],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
