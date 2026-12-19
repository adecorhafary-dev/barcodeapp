<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Order;
use App\Models\Product;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TableOrderingTest extends TestCase
{
    use DatabaseTransactions;

    public function test_qr_token_resolves_active_table_and_rejects_invalid_or_inactive_tokens(): void
    {
        $table = $this->createTable('VALID-TOKEN', true);

        $this->get('/table/'.$table->qr_token)
            ->assertRedirect('/menu');

        $this->get('/table/invalid-token')->assertNotFound();

        $inactive = $this->createTable('INACTIVE-TOKEN', false);
        $this->get('/table/'.$inactive->qr_token)->assertNotFound();
    }

    public function test_cart_and_checkout_use_server_prices_and_prevent_double_checkout(): void
    {
        app()->instance(MidtransService::class, new class extends MidtransService {
            public function createTransaction(\App\Models\Order $order, string $paymentMethod): array
            {
                return [
                    'token' => 'test-snap-token',
                    'redirect_url' => 'https://example.test/pay',
                ];
            }
        });

        $table = $this->createTable('CHECKOUT-TOKEN', true);
        $product = $this->createProduct('22000.00', true);

        $this->get('/table/'.$table->qr_token)->assertRedirect('/menu');

        $this->post('/keranjang', [
            'product_id' => $product->id,
            'quantity' => 2,
            'note' => 'Kurang manis',
        ])->assertRedirect();

        $this->patch('/keranjang/'.$product->id, [
            'quantity' => 3,
        ])->assertRedirect();

        $this->post('/checkout', [
            'payment_method' => 'qris',
            'checkout_token' => 'double-click-token',
        ])->assertRedirect();

        $order = Order::where('customer_session_id', session()->getId())->firstOrFail();

        $this->assertSame('66000.00', $order->subtotal);
        $this->assertSame('pending_payment', $order->status->value);
        $this->assertSame('pending', $order->payment_status->value);
        $this->assertSame('22000.00', $order->items()->first()->unit_price);

        $this->post('/checkout', [
            'payment_method' => 'qris',
            'checkout_token' => 'double-click-token',
        ])->assertRedirect();

        $this->assertSame(1, Order::where('table_id', $table->id)->count());
    }

    public function test_unavailable_product_cannot_be_added(): void
    {
        $table = $this->createTable('UNAVAILABLE-TOKEN', true);
        $product = $this->createProduct('10000.00', false);

        $this->get('/table/'.$table->qr_token);
        $this->post('/keranjang', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertNotFound();
    }

    private function createTable(string $token, bool $active): DiningTable
    {
        return DiningTable::create([
            'table_number' => 'TEST-'.substr(md5($token), 0, 8),
            'name' => 'Meja Test',
            'qr_token' => $token,
            'is_active' => $active,
        ]);
    }

    private function createProduct(string $price, bool $available): Product
    {
        $category = Category::create([
            'name' => 'Test Category '.uniqid(),
            'slug' => 'test-category-'.uniqid(),
            'is_active' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Test Product '.uniqid(),
            'slug' => 'test-product-'.uniqid(),
            'price' => $price,
            'is_available' => $available,
            'is_featured' => false,
        ]);
    }
}
