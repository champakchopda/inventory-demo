<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Events\ProductCreated;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Dell XPS 13',
                'sku' => 'DELLXPS13',
                'quantity' => 10,
                'price' => 1200,
                'is_active' => true,
            ],
            [
                'name' => 'Apple iPhone 14',
                'sku' => 'IPHONE14',
                'quantity' => 15,
                'price' => 999,
                'is_active' => true,
            ],
            [
                'name' => 'Samsung Galaxy S23',
                'sku' => 'SAMS23',
                'quantity' => 20,
                'price' => 850,
                'is_active' => true,
            ],
        ];

        foreach ($products as $data) {
            $product = Product::create($data);

            // Dispatch event to create initial inventory log
            ProductCreated::dispatch(
                $product,
                'create',
                "Product '{$product->name}' created with quantity {$product->quantity} and price {$product->price}"
            );
        }
    }
}
