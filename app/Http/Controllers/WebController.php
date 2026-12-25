<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Illuminate\View\View;

class WebController extends Controller
{
    public function index(): View
    {
        $statistics = [
            'categories' => Category::count(),
            'products' => Product::count(),
            'orders' => Order::count(),
            'revenue' => Order::where('status', 'delivered')
                ->sum('total_amount'),
        ];

        $categories = Category::withCount('products')->get();

        $products = Product::with('category')
            ->latest('id')
            ->get();

        $orders = Order::with('items.product')
            ->latest('id')
            ->get();

        return view('dashboard', compact(
            'statistics',
            'categories',
            'products',
            'orders'
        ));
    }
}
