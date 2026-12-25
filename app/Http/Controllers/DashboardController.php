<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $statistics = [
            'total_categories' => Category::count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_order_items' => OrderItem::count(),

            'total_revenue' => Order::where(
                'status',
                'delivered'
            )->sum('total_amount'),

            'pending_orders' => Order::where(
                'status',
                'pending'
            )->count(),

            'delivered_orders' => Order::where(
                'status',
                'delivered'
            )->count(),

            'cancelled_orders' => Order::where(
                'status',
                'cancelled'
            )->count(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Dashboard statistics fetched successfully',
            'data' => $statistics,
        ], 200);
    }
}
