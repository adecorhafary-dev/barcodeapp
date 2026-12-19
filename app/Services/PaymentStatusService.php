<?php

namespace App\Services;

use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class PaymentStatusService
{
    public function apply(
        Payment $payment,
        string $transactionStatus,
        string $transactionId,
        ?string $paidAt = null,
        ?string $fraudStatus = null
    ): Payment {
        return DB::transaction(function () use (
            $payment,
            $transactionStatus,
            $transactionId,
            $paidAt,
            $fraudStatus
        ) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            $order = Order::whereKey($payment->order_id)->lockForUpdate()->firstOrFail();

            $mapping = $this->mapping($transactionStatus, $fraudStatus);

            if (! $this->canApply($payment->status, $mapping['payment_status'])) {
                return $payment->load('order');
            }

            $payment->gateway_transaction_id = $transactionId;
            $payment->status = $mapping['payment_status'];
            $payment->paid_at = $mapping['payment_status'] === PaymentStatus::Paid
                ? ($paidAt ? Carbon::parse($paidAt) : now())
                : null;
            $payment->save();

            $order->payment_status = $mapping['payment_status'] === PaymentStatus::Paid
                ? OrderPaymentStatus::Paid
                : ($mapping['payment_status'] === PaymentStatus::Pending
                    ? OrderPaymentStatus::Pending
                    : ($mapping['payment_status'] === PaymentStatus::Refunded
                        ? OrderPaymentStatus::Refunded
                        : OrderPaymentStatus::Failed));

            if ($order->status->value !== $mapping['order_status']->value) {
                $order->status = $mapping['order_status'];
            }

            $order->save();

            return $payment->load('order');
        });
    }

    private function mapping(string $transactionStatus, ?string $fraudStatus): array
    {
        if ($transactionStatus === 'capture'
            && in_array($fraudStatus, ['challenge', 'deny'], true)
        ) {
            return [
                'payment_status' => PaymentStatus::Pending,
                'order_status' => OrderStatus::PendingPayment,
            ];
        }

        return match ($transactionStatus) {
            'capture', 'settlement' => [
                'payment_status' => PaymentStatus::Paid,
                'order_status' => OrderStatus::Paid,
            ],
            'pending' => [
                'payment_status' => PaymentStatus::Pending,
                'order_status' => OrderStatus::PendingPayment,
            ],
            'expire' => [
                'payment_status' => PaymentStatus::Failed,
                'order_status' => OrderStatus::Expired,
            ],
            'cancel', 'deny', 'failure' => [
                'payment_status' => PaymentStatus::Failed,
                'order_status' => OrderStatus::Cancelled,
            ],
            'refund', 'partial_refund', 'chargeback', 'partial_chargeback' => [
                'payment_status' => PaymentStatus::Refunded,
                'order_status' => OrderStatus::Cancelled,
            ],
            default => [
                'payment_status' => PaymentStatus::Pending,
                'order_status' => OrderStatus::PendingPayment,
            ],
        };
    }

    private function canApply(PaymentStatus $current, PaymentStatus $next): bool
    {
        if ($current === PaymentStatus::Refunded) {
            return false;
        }

        if ($next === PaymentStatus::Paid) {
            return true;
        }

        if ($current === PaymentStatus::Paid) {
            return $next === PaymentStatus::Refunded;
        }

        if ($next === PaymentStatus::Pending) {
            return $current !== PaymentStatus::Paid;
        }

        return $current !== PaymentStatus::Paid;
    }
}
