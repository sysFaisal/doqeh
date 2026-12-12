<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentStatusRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function store(StorePaymentRequest $request, int $id): JsonResponse
    {
        $order = Order::where('user_id', $request->user()->id)->find($id);

        if (! $order) {
            return ApiResponse::make(404, 'Order tidak ditemukan');
        }

        if ($order->payment()->exists()) {
            return ApiResponse::make(409, 'Order sudah memiliki pembayaran');
        }

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method' => $request->validated('payment_method'),
            'amount' => $order->total_price,
            'payment_status' => 'pending',
        ]);

        return ApiResponse::make(201, 'Pembayaran dibuat', $payment);
    }

    public function adminUpdateStatus(UpdatePaymentStatusRequest $request, int $id): JsonResponse
    {
        $payment = Payment::where('order_id', $id)->first();

        if (! $payment) {
            return ApiResponse::make(404, 'Pembayaran tidak ditemukan');
        }

        $status = $request->validated('payment_status');

        $payment->update([
            'payment_status' => $status,
            'payment_date' => $status === 'paid' ? now() : null,
        ]);

        return ApiResponse::make(200, 'Status pembayaran diperbarui', $payment);
    }
}
