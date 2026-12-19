<?php

namespace App\Services;

use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderStatusService
{
    private const ALLOWED_TRANSITIONS = [
        'pending_payment' => ['paid', 'cancelled', 'expired'],
        'paid' => ['processing', 'cancelled'],
        'processing' => ['ready', 'cancelled'],
        'ready' => ['completed'],
        'completed' => [],
        'cancelled' => [],
        'expired' => [],
    ];

    public function update(Order $order, ?OrderStatus $status, ?OrderPaymentStatus $paymentStatus): Order
    {
        return DB::transaction(function () use ($order, $status, $paymentStatus) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($status && ! $this->canTransition($order->status, $status)) {
                throw ValidationException::withMessages([
                    'status' => ['Transisi status pesanan tidak valid.'],
                ]);
            }

            if ($status) {
                $order->status = $status;
            }

            if ($paymentStatus) {
                $order->payment_status = $paymentStatus;
            }

            $order->save();

            return $order->load(['table', 'user', 'items.product', 'payments']);
        });
    }

    private function canTransition(OrderStatus $current, OrderStatus $next): bool
    {
        return in_array($next->value, self::ALLOWED_TRANSITIONS[$current->value], true);
    }
}
