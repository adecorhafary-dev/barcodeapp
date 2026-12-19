<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use DatabaseTransactions;

    public function test_order_service_creates_order_and_product_snapshot(): void
    {
        $category = Category::create([
            'name' => 'Minuman',
            'slug' => 'test-minuman',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu',
            'slug' => 'test-kopi-susu',
            'price' => '22000.00',
            'is_available' => true,
            'is_featured' => true,
        ]);

        $table = DiningTable::create([
            'table_number' => 'TEST-08',
            'name' => 'Meja Test 08',
            'qr_token' => str_repeat('b', 64),
            'is_active' => true,
        ]);

        $order = app(OrderService::class)->create([
            'table_id' => $table->id,
            'customer_session_id' => 'test-session',
            'notes' => null,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                    'note' => 'Kurang manis',
                ],
            ],
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'table_id' => $table->id,
            'subtotal' => '44000.00',
            'total' => '44000.00',
            'status' => 'pending_payment',
            'payment_status' => 'unpaid',
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Kopi Susu',
            'unit_price' => '22000.00',
            'quantity' => 2,
            'subtotal' => '44000.00',
        ]);

        $product->update([
            'name' => 'Nama Produk Diubah',
            'price' => '30000.00',
        ]);

        $item = $order->items()->firstOrFail();

        $this->assertSame('Kopi Susu', $item->product_name);
        $this->assertSame('22000.00', $item->unit_price);
    }
}
