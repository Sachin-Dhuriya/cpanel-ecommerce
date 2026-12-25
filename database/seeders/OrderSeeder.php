<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['Amit Sharma', 'amit@example.com', 'pending'],
            ['Rahul Verma', 'rahul@example.com', 'confirmed'],
            ['Priya Patel', 'priya@example.com', 'shipped'],
            ['Neha Singh', 'neha@example.com', 'delivered'],
            ['Rohan Gupta', 'rohan@example.com', 'cancelled'],
        ];

        foreach ($customers as [$name, $email, $status]) {

            DB::transaction(function () use ($name, $email, $status) {

                $order = Order::firstOrCreate(
                    ['customer_email' => $email],
                    [
                        'customer_name' => $name,
                        'total_amount' => 0,
                        'status' => $status,
                    ]
                );

                if (!$order->wasRecentlyCreated) {
                    return;
                }

                $products = Product::inRandomOrder()
                    ->limit(2)
                    ->get();

                $total = 0;

                foreach ($products as $product) {

                    $quantity = rand(1, 3);

                    $order->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $product->price,
                    ]);

                    $total += $product->price * $quantity;
                }

                $order->update([
                    'total_amount' => $total,
                ]);
            });
        }
    }
}
