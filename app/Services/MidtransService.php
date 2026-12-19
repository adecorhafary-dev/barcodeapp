<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = (string) config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createTransaction(Order $order, string $paymentMethod): array
    {
        $enabledPayments = match ($paymentMethod) {
            'qris' => ['qris'],
            'card' => ['credit_card'],
            default => ['qris', 'credit_card'],
        };

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) round((float) $order->total),
            ],
            'enabled_payments' => $enabledPayments,
            'item_details' => $order->items->map(fn ($item) => [
                'id' => (string) $item->product_id,
                'price' => (int) round((float) $item->unit_price),
                'quantity' => $item->quantity,
                'name' => mb_substr($item->product_name, 0, 50),
            ])->all(),
            'callbacks' => [
                'finish' => route('payment.return', ['orderNumber' => $order->order_number]),
                'unfinish' => route('payment.return', ['orderNumber' => $order->order_number]),
                'error' => route('payment.return', ['orderNumber' => $order->order_number]),
            ],
        ];

        try {
            $response = Snap::createTransaction($params);

            return [
                'token' => $response->token,
                'redirect_url' => $response->redirect_url,
            ];
        } catch (\Throwable $exception) {
            Log::error('Midtrans transaction creation failed', [
                'order_number' => $order->order_number,
                'exception' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    public function status(string $orderNumber): array
    {
        try {
            $response = Transaction::status($orderNumber);

            return (array) $response;
        } catch (\Throwable $exception) {
            Log::warning('Midtrans status verification failed', [
                'order_number' => $orderNumber,
                'exception' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    public function isConfigured(): bool
    {
        return filled(config('midtrans.server_key'))
            && filled(config('midtrans.client_key'));
    }
}
