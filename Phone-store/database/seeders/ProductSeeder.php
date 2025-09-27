<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Samsung Galaxy S25 Ultra',
                'description' => 'Flagship mới nhất với camera 200MP, màn hình AMOLED 120Hz.',
                'price' => 37990000,
                'stock' => 50,
                'image' => 'phones/s25-ultra.jpg',
                'category_id' => 1, // Samsung
            ],
            [
                'name' => 'Apple iPhone 17 Pro Max',
                'description' => 'iPhone tối tân, chip A19 Pro, hệ điều hành iOS 19.',
                'price' => 41990000,
                'stock' => 30,
                'image' => 'phones/iphone17-pro-max.jpg',
                'category_id' => 2, // Apple
            ],
            [
                'name' => 'Google Pixel 10 Pro',
                'description' => 'Camera AI mạnh mẽ, trải nghiệm Android gốc.',
                'price' => 25990000,
                'stock' => 40,
                'image' => 'phones/pixel10-pro.jpg',
                'category_id' => 3, // Google
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
