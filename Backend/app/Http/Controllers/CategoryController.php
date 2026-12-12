<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::make(200, 'OK', Category::all());
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = Category::create($request->validated());

        return ApiResponse::make(201, 'Kategori dibuat', $category);
    }

    public function destroy(int $id): JsonResponse
    {
        $category = Category::find($id);

        if (! $category) {
            return ApiResponse::make(404, 'Kategori tidak ditemukan');
        }

        if ($category->products()->exists()) {
            return ApiResponse::make(409, 'Kategori masih memiliki produk');
        }

        $category->delete();

        return ApiResponse::make(200, 'Kategori dihapus');
    }
}
