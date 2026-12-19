<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MidtransNotificationService
{
    public function __construct(
        private readonly PaymentStatusService $paymentStatus,
        private readonly MidtransService $midtrans
    ) {
    }

    public function handle(array $payload): PaymentNotification
    {
        $this->validateSignature($payload);
        $this->validateRequiredFields($payload);

        $payment = Payment::query()
            ->where('gateway', 'midtrans')
            ->where('gateway_order_id', $payload['order_id'])
            ->first();

        if (! $payment) {
            throw ValidationException::withMessages([
                'order_id' => ['Transaksi Midtrans tidak ditemukan.'],
            ]);
        }

        $expectedAmount = number_format((float) $payment->amount, 2, '.', '');
        $receivedAmount = number_format((float) $payload['gross_amount'], 2, '.', '');

        if (! hash_equals($expectedAmount, $receivedAmount)) {
            throw ValidationException::withMessages([
                'gross_amount' => ['Nominal pembayaran tidak sesuai.'],
            ]);
        }

        $notificationId = implode(':', [
            $payload['transaction_id'],
            $payload['transaction_status'],
            $receivedAmount,
        ]);

        return DB::transaction(function () use ($payload, $payment, $notificationId) {
            $notification = PaymentNotification::firstOrCreate(
                ['notification_id' => $notificationId],
                [
                    'payment_id' => $payment->id,
                    'gateway' => 'midtrans',
                    'transaction_reference' => $payload['transaction_id'],
                    'status' => 'received',
                    'received_at' => now(),
                    'payload' => $this->safePayload($payload),
                ]
            );

            if (! $notification->wasRecentlyCreated) {
                return $notification;
            }

            $verified = $this->midtrans->status($payload['order_id']);

            $this->validateVerifiedStatus($payload, $verified);

            $this->paymentStatus->apply(
                $payment,
                $verified['transaction_status'],
                $verified['transaction_id'],
                $verified['settlement_time'] ?? null,
                $verified['fraud_status'] ?? null
            );

            $notification->update([
                'status' => 'processed',
                'processed_at' => now(),
            ]);

            return $notification->refresh();
        });
    }

    private function validateSignature(array $payload): void
    {
        $required = ['order_id', 'status_code', 'gross_amount', 'signature_key'];

        foreach ($required as $field) {
            if (! isset($payload[$field]) || ! is_string($payload[$field]) && ! is_numeric($payload[$field])) {
                throw ValidationException::withMessages([
                    'signature_key' => ['Payload webhook tidak lengkap.'],
                ]);
            }
        }

        $expected = hash('sha512', implode('', [
            (string) $payload['order_id'],
            (string) $payload['status_code'],
            (string) $payload['gross_amount'],
            (string) config('midtrans.server_key'),
        ]));

        if (! hash_equals($expected, (string) $payload['signature_key'])) {
            throw ValidationException::withMessages([
                'signature_key' => ['Signature Midtrans tidak valid.'],
            ]);
        }
    }

    private function validateRequiredFields(array $payload): void
    {
        foreach (['transaction_id', 'transaction_status', 'order_id', 'gross_amount'] as $field) {
            if (! isset($payload[$field]) || $payload[$field] === '') {
                throw ValidationException::withMessages([
                    'payload' => ['Payload webhook tidak lengkap.'],
                ]);
            }
        }
    }

    private function validateVerifiedStatus(array $payload, array $verified): void
    {
        if (($verified['order_id'] ?? null) !== $payload['order_id']
            || ($verified['transaction_id'] ?? null) !== $payload['transaction_id']
            || ($verified['transaction_status'] ?? null) !== $payload['transaction_status']
            || number_format((float) ($verified['gross_amount'] ?? 0), 2, '.', '')
                !== number_format((float) $payload['gross_amount'], 2, '.', '')
            || (isset($payload['fraud_status'])
                && ($verified['fraud_status'] ?? null) !== $payload['fraud_status'])
        ) {
            throw ValidationException::withMessages([
                'transaction' => ['Status server Midtrans tidak cocok dengan webhook.'],
            ]);
        }
    }

    private function safePayload(array $payload): array
    {
        $blocked = [
            'masked_card',
            'card_token',
            'saved_token_id',
            'approval_code',
            'payment_code',
            'bill_key',
            'biller_code',
            'va_numbers',
            'permata_va_number',
            'bank',
            'acquirer',
        ];

        return collect($payload)->except($blocked)->all();
    }
}
