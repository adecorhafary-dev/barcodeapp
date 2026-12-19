<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Payment;
use App\Models\PaymentNotification;
use App\Models\Product;
use App\Services\MidtransNotificationService;
use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class MidtransWebhookTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        config(['midtrans.server_key' => 'test-server-key']);
    }

    public function test_settlement_payment_updates_order_to_paid(): void
    {
        [$payment, $payload] = $this->createPaymentAndPayload('settlement');

        $notification = $this->service(['transaction_status' => 'settlement'])->handle($payload);

        $this->assertSame('processed', $notification->status->value);
        $this->assertSame('paid', $payment->refresh()->status->value);
        $this->assertSame('paid', $payment->order->refresh()->payment_status->value);
        $this->assertSame('paid', $payment->order->refresh()->status->value);
    }

    public function test_pending_payment_keeps_order_waiting_for_payment(): void
    {
        [$payment, $payload] = $this->createPaymentAndPayload('pending');

        $this->service(['transaction_status' => 'pending'])->handle($payload);

        $this->assertSame('pending', $payment->refresh()->status->value);
        $this->assertSame('pending_payment', $payment->order->refresh()->status->value);
    }

    public function test_expired_and_cancelled_statuses_are_mapped_safely(): void
    {
        [$expiredPayment, $expiredPayload] = $this->createPaymentAndPayload('expire');
        $this->service(['transaction_status' => 'expire'])->handle($expiredPayload);

        $this->assertSame('failed', $expiredPayment->refresh()->status->value);
        $this->assertSame('expired', $expiredPayment->order->refresh()->status->value);

        [$cancelledPayment, $cancelledPayload] = $this->createPaymentAndPayload('cancel');
        $this->service(['transaction_status' => 'cancel'])->handle($cancelledPayload);

        $this->assertSame('failed', $cancelledPayment->refresh()->status->value);
        $this->assertSame('cancelled', $cancelledPayment->order->refresh()->status->value);

        [$deniedPayment, $deniedPayload] = $this->createPaymentAndPayload('deny');
        $this->service(['transaction_status' => 'deny'])->handle($deniedPayload);

        $this->assertSame('failed', $deniedPayment->refresh()->status->value);
        $this->assertSame('cancelled', $deniedPayment->order->refresh()->status->value);
    }

    public function test_duplicate_notification_is_idempotent(): void
    {
        [$payment, $payload] = $this->createPaymentAndPayload('settlement');
        $service = $this->service(['transaction_status' => 'settlement']);

        $service->handle($payload);
        $service->handle($payload);

        $this->assertSame(1, PaymentNotification::where('payment_id', $payment->id)->count());
    }

    public function test_out_of_order_pending_notification_does_not_overwrite_paid(): void
    {
        [$payment, $payload] = $this->createPaymentAndPayload('settlement');
        $this->service(['transaction_status' => 'settlement'])->handle($payload);

        $pendingPayload = $this->payloadFor($payment, 'pending');
        $this->service(['transaction_status' => 'pending'])->handle($pendingPayload);

        $this->assertSame('paid', $payment->refresh()->status->value);
        $this->assertSame('paid', $payment->order->refresh()->status->value);
    }

    public function test_capture_with_fraud_challenge_stays_pending(): void
    {
        [$payment, $payload] = $this->createPaymentAndPayload('capture');
        $payload['fraud_status'] = 'challenge';
        $payload['signature_key'] = $this->signature($payload);

        $this->service([
            'transaction_status' => 'capture',
            'fraud_status' => 'challenge',
        ])->handle($payload);

        $this->assertSame('pending', $payment->refresh()->status->value);
        $this->assertSame('pending_payment', $payment->order->refresh()->status->value);
    }

    public function test_invalid_signature_is_rejected(): void
    {
        [, $payload] = $this->createPaymentAndPayload('settlement');
        $payload['signature_key'] = str_repeat('0', 128);

        $this->expectException(ValidationException::class);
        $this->service(['transaction_status' => 'settlement'])->handle($payload);
    }

    public function test_nominal_mismatch_is_rejected(): void
    {
        [, $payload] = $this->createPaymentAndPayload('settlement');
        $payload['gross_amount'] = '1.00';
        $payload['signature_key'] = $this->signature($payload);

        $this->expectException(ValidationException::class);
        $this->service(['transaction_status' => 'settlement'])->handle($payload);
    }

    public function test_transaction_not_found_is_rejected(): void
    {
        [, $payload] = $this->createPaymentAndPayload('settlement');
        $payload['order_id'] = 'UNKNOWN-ORDER';
        $payload['signature_key'] = $this->signature($payload);

        $this->expectException(ValidationException::class);
        $this->service(['transaction_status' => 'settlement'])->handle($payload);
    }

    private function service(array $status): MidtransNotificationService
    {
        $midtrans = new class($status) extends MidtransService {
            public function __construct(private array $status)
            {
            }

            public function status(string $orderNumber): array
            {
                return [
                    'order_id' => $orderNumber,
                    'transaction_id' => 'test-'.$orderNumber,
                    'transaction_status' => $this->status['transaction_status'],
                    'gross_amount' => $this->status['gross_amount'] ?? '22000.00',
                    'fraud_status' => $this->status['fraud_status'] ?? null,
                    'settlement_time' => '2026-12-17 23:00:00',
                ];
            }
        };

        return new MidtransNotificationService(
            app(\App\Services\PaymentStatusService::class),
            $midtrans
        );
    }

    private function createPaymentAndPayload(string $transactionStatus): array
    {
        $category = Category::create([
            'name' => 'Test Category '.uniqid(),
            'slug' => 'test-category-'.uniqid(),
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Product',
            'slug' => 'test-product-'.uniqid(),
            'price' => '22000.00',
            'is_available' => true,
            'is_featured' => false,
        ]);
        $table = DiningTable::create([
            'table_number' => 'TEST-'.uniqid(),
            'name' => 'Meja Test',
            'qr_token' => hash('sha256', uniqid()),
            'is_active' => true,
        ]);

        $order = app(OrderService::class)->create([
            'table_id' => $table->id,
            'customer_session_id' => 'test-session',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 1,
                    'note' => null,
                ],
            ],
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'gateway' => 'midtrans',
            'gateway_order_id' => $order->order_number,
            'method' => 'qris',
            'amount' => $order->total,
            'status' => 'pending',
        ]);

        return [$payment, $this->payloadFor($payment, $transactionStatus)];
    }

    private function payloadFor(Payment $payment, string $transactionStatus): array
    {
        $payload = [
            'order_id' => $payment->gateway_order_id,
            'transaction_id' => 'test-'.$payment->gateway_order_id,
            'transaction_status' => $transactionStatus,
            'status_code' => '200',
            'gross_amount' => number_format((float) $payment->amount, 2, '.', ''),
            'payment_type' => 'qris',
            'masked_card' => 'sensitive-value',
        ];
        $payload['signature_key'] = $this->signature($payload);

        return $payload;
    }

    private function signature(array $payload): string
    {
        return hash('sha512', implode('', [
            $payload['order_id'],
            $payload['status_code'],
            $payload['gross_amount'],
            config('midtrans.server_key'),
        ]));
    }
}
