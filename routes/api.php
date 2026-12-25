<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'Ecommerce API is running',
        'timestamp' => now()->toDateTimeString(),
    ], 200);
});

Route::get('/dashboard', [
    DashboardController::class,
    'index',
]);

Route::get('/categories', [
    CategoryController::class,
    'index',
]);

Route::prefix('products')->group(function () {

    Route::get('/', [
        ProductController::class,
        'index',
    ]);

    Route::get('/{id}', [
        ProductController::class,
        'show',
    ])->whereNumber('id');
});

Route::prefix('orders')->group(function () {

    Route::get('/', [
        OrderController::class,
        'index',
    ]);

    Route::get('/{id}', [
        OrderController::class,
        'show',
    ])->whereNumber('id');
});
