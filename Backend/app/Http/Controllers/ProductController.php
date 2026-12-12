<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\UpdateStockRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = Product::query()
            ->when($request->integer('category_id'), fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->when($request->boolean('available'), fn ($query) => $query->where('is_available', true))
            ->get();

        return ApiResponse::make(200, 'OK', $products);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::find($id);

        if (! $product) {
            return ApiResponse::make(404, 'Produk tidak ditemukan');
        }

        return ApiResponse::make(200, 'OK', $product);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return ApiResponse::make(201, 'Produk dibuat', $product);
    }

    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $product = Product::find($id);

        if (! $product) {
            return ApiResponse::make(404, 'Produk tidak ditemukan');
        }

        $product->update($request->validated());

        return ApiResponse::make(200, 'Produk diperbarui', $product);
    }

    public function destroy(int $id): JsonResponse
    {
        $product = Product::find($id);

        if (! $product) {
            return ApiResponse::make(404, 'Produk tidak ditemukan');
        }

        if ($product->orderItems()->exists()) {
            return ApiResponse::make(409, 'Produk sudah dipakai pada order');
        }

        $product->delete();

        return ApiResponse::make(200, 'Produk dihapus');
    }

    public function adminUpdateStock(UpdateStockRequest $request, int $id): JsonResponse
    {
        $product = Product::find($id);

        if (! $product) {
            return ApiResponse::make(404, 'Produk tidak ditemukan');
        }

        $product->update($request->validated());

        return ApiResponse::make(200, 'Stok produk diperbarui', $product);
    }
}
