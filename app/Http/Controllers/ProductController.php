<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:150',
            'category_id' => 'nullable|integer|min:1',
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:100',
        ]);

        $query = Product::with('category')
            ->where('is_active', true);

        if (!empty($validated['search'])) {
            $query->where(
                'name',
                'like',
                '%' . $validated['search'] . '%'
            );
        }

        if (!empty($validated['category_id'])) {
            $query->where(
                'category_id',
                $validated['category_id']
            );
        }

        $products = $query
            ->latest('id')
            ->paginate($validated['limit'] ?? 10)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'Products fetched successfully',
            'data' => $products,
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with('category')
            ->where('is_active', true)
            ->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product fetched successfully',
            'data' => $product,
        ], 200);
    }
}
