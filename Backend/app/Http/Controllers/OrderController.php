<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with(['orderItems.product', 'payment'])
            ->latest()
            ->get();

        return ApiResponse::make(200, 'OK', $orders);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $data = $request->validated();
        $products = Product::whereIn('id', array_column($data['items'], 'product_id'))
            ->get()
            ->keyBy('id');

        foreach ($data['items'] as $item) {
            $product = $products->get($item['product_id']);

            if (! $product) {
                return ApiResponse::make(422, 'Produk tidak ditemukan');
            }

            if (! $product->is_available) {
                return ApiResponse::make(422, "Produk {$product->name} tidak tersedia");
            }

            if ($product->stock < $item['quantity']) {
                return ApiResponse::make(422, "Stok {$product->name} tidak cukup");
            }
        }

        $order = DB::transaction(function () use ($data, $products, $request) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'ORD-'.Str::upper(Str::random(8)),
                'pickup_code' => 'PKP-'.Str::upper(Str::random(6)),
                'total_price' => 0,
                'order_status' => 'pending',
                'ordered_at' => now(),
                'pickup_at' => $data['pickup_at'] ?? null,
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            $order->update(['total_price' => $total]);

            return $order;
        });

        return ApiResponse::make(201, 'Order dibuat', $order->load('orderItems.product', 'payment'));
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $order = Order::where('user_id', $request->user()->id)
            ->with(['orderItems.product', 'payment'])
            ->find($id);

        if (! $order) {
            return ApiResponse::make(404, 'Order tidak ditemukan');
        }

        return ApiResponse::make(200, 'OK', $order);
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $order = Order::where('user_id', $request->user()->id)->find($id);

        if (! $order) {
            return ApiResponse::make(404, 'Order tidak ditemukan');
        }

        if (in_array($order->order_status, ['completed', 'cancelled'], true)) {
            return ApiResponse::make(422, 'Order tidak bisa dibatalkan');
        }

        $order->update(['order_status' => 'cancelled']);

        return ApiResponse::make(200, 'Order dibatalkan', $order);
    }

    public function adminIndex(Request $request): JsonResponse
    {
        $orders = Order::with(['user', 'orderItems.product', 'payment'])
            ->when($request->input('order_status'), fn ($query, $status) => $query->where('order_status', $status))
            ->latest('ordered_at')
            ->get();

        return ApiResponse::make(200, 'OK', $orders);
    }

    public function adminUpdateStatus(UpdateOrderStatusRequest $request, int $id): JsonResponse
    {
        $order = Order::find($id);

        if (! $order) {
            return ApiResponse::make(404, 'Order tidak ditemukan');
        }

        $status = $request->validated('order_status');

        $order->update([
            'order_status' => $status,
            'completed_at' => $status === 'completed' ? now() : null,
        ]);

        return ApiResponse::make(200, 'Status order diperbarui', $order);
    }
}
