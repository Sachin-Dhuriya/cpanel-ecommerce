<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            'men' => [
                ['Cotton T-Shirt', 499, 100],
                ['Slim Fit Jeans', 1299, 50],
                ['Casual Shirt', 899, 75],
                ['Formal Trousers', 1499, 40],
            ],

            'women' => [
                ['Printed Kurti', 799, 60],
                ['Summer Dress', 1199, 45],
                ['Denim Jacket', 1599, 30],
                ['Casual Top', 599, 80],
            ],

            'kids' => [
                ['Kids T-Shirt', 299, 100],
                ['Kids Jeans', 699, 60],
                ['Kids Hoodie', 899, 40],
                ['Kids Shorts', 399, 70],
            ],

            'footwear' => [
                ['Running Shoes', 1999, 50],
                ['Casual Sneakers', 1499, 60],
                ['Formal Shoes', 2499, 30],
                ['Sports Sandals', 799, 80],
            ],

            'accessories' => [
                ['Leather Wallet', 499, 100],
                ['Classic Watch', 1999, 40],
                ['Travel Backpack', 1299, 60],
                ['Sunglasses', 699, 90],
            ],
        ];

        foreach ($products as $categorySlug => $items) {

            $category = Category::where(
                'slug',
                $categorySlug
            )->firstOrFail();

            foreach ($items as [$name, $price, $stock]) {

                Product::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'description' => 'Premium quality ' . $name,
                        'price' => $price,
                        'stock' => $stock,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
