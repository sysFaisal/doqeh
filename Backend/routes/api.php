<?php

use App\Http\Controllers\AuthController;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Auth
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', function () {
            // TODO: akhiri sesi & cabut token aktif
        });

        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // Categories
        Route::prefix('categories')->group(function () {
            Route::get('/', function () {
                // TODO: tampilkan seluruh kategori
            });

            Route::post('/', function (StoreCategoryRequest $request) {
                // TODO: tambahkan kategori baru
            });

            Route::delete('/{id}', function () {
                // TODO: hapus kategori
            });
        });

        // Products
        Route::prefix('products')->group(function () {
            Route::get('/', function () {
                // TODO: tampilkan seluruh produk (bisa filter kategori)
            });

            Route::get('/{id}', function () {
                // TODO: tampilkan detail produk
            });

            Route::post('/', function (StoreProductRequest $request) {
                // TODO: tambahkan produk baru
            });

            Route::match(['put', 'patch'], '/{id}', function (UpdateProductRequest $request) {
                // TODO: ubah detail produk
            });

            Route::delete('/{id}', function () {
                // TODO: hapus produk
            });
        });

        // Orders
        Route::prefix('orders')->group(function () {
            Route::get('/', function () {
                // TODO: tampilkan seluruh order user
            });

            Route::post('/', function (StoreOrderRequest $request) {
                // TODO: buat order baru
            });

            Route::get('/{id}', function () {
                // TODO: tampilkan detail order
            });

            Route::patch('/{id}/cancel', function () {
                // TODO: batalkan order
            });

            Route::post('/{id}/payment', function (StorePaymentRequest $request) {
                // TODO: buat pembayaran order
            });
        });
    });
});
