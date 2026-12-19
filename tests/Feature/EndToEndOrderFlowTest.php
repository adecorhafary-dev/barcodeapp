<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\MidtransNotificationService;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EndToEndOrderFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_full_customer_to_cashier_flow_with_verified_webhook(): void
    {
        config(['midtrans.server_key' => 'test-server-key']);

        $table = DiningTable::create([
            'table_number' => 'FLOW-01',
            'name' => 'Meja Flow',
            'qr_token' => str_repeat('f', 64),
            'is_active' => true,
        ]);
        $category = Category::create([
            'name' => 'Flow Category',
            'slug' => 'flow-category',
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Flow Coffee',
            'slug' => 'flow-coffee',
            'price' => '25000.00',
            'is_available' => true,
            'is_featured' => true,
        ]);

        app()->instance(MidtransService::class, new class extends MidtransService {
            public function createTransaction(Order $order, string $paymentMethod): array
            {
                return [
                    'token' => 'test-snap-token',
                    'redirect_url' => 'https://example.test/pay',
                ];
            }

            public function status(string $orderNumber): array
            {
                return [
                    'order_id' => $orderNumber,
                    'transaction_id' => 'flow-transaction',
                    'transaction_status' => 'settlement',
                    'gross_amount' => '25000.00',
                    'settlement_time' => '2026-12-17 23:00:00',
                ];
            }
        });

        $this->get('/table/'.$table->qr_token)->assertRedirect('/menu');
        $this->get('/menu')->assertOk();
        $this->post('/keranjang', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect();

        $this->post('/checkout', [
            'payment_method' => 'qris',
            'checkout_token' => 'flow-checkout',
        ])->assertRedirect();

        $order = Order::where('table_id', $table->id)->firstOrFail();
        $this->assertSame('pending_payment', $order->status->value);
        $this->assertSame('pending', $order->payment_status->value);

        $payload = [
            'order_id' => $order->order_number,
            'transaction_id' => 'flow-transaction',
            'transaction_status' => 'settlement',
            'status_code' => '200',
            'gross_amount' => '25000.00',
            'payment_type' => 'qris',
        ];
        $payload['signature_key'] = hash('sha512', implode('', [
            $payload['order_id'],
            $payload['status_code'],
            $payload['gross_amount'],
            config('midtrans.server_key'),
        ]));

        $this->postJson('/api/v1/payments/midtrans/notification', $payload)
            ->assertOk();

        $order->refresh();
        $this->assertSame('paid', $order->status->value);
        $this->assertSame('paid', $order->payment_status->value);

        $cashier = User::create([
            'name' => 'Flow Cashier',
            'email' => 'flow-cashier-'.uniqid().'@example.test',
            'password' => bcrypt('password'),
            'role' => UserRole::Cashier,
            'status' => 'active',
        ]);

        $this->actingAs($cashier)
            ->get('/cashier/dashboard')
            ->assertOk()
            ->assertSee($order->order_number);

        $this->actingAs($cashier)
            ->patch('/cashier/orders/'.$order->id.'/status', [
                'status' => 'processing',
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('processing', $order->status->value);

        $this->withSession([
            'kedai_iteng.customer_session_id' => $order->customer_session_id,
        ])->get('/pesanan/'.$order->order_number)
            ->assertOk()
            ->assertSee('Sedang disiapkan');

        $this->actingAs($cashier)
            ->patch('/cashier/orders/'.$order->id.'/status', [
                'status' => 'ready',
            ])
            ->assertRedirect();

        $this->actingAs($cashier)
            ->patch('/cashier/orders/'.$order->id.'/status', [
                'status' => 'completed',
            ])
            ->assertRedirect();

        $this->assertSame('completed', $order->refresh()->status->value);
    }
}
