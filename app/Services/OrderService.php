<?php

namespace App\Services;

use App\Models\DiningTable;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function create(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            DiningTable::query()
                ->active()
                ->whereKey($data['table_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $items = collect($data['items']);
            $productIds = $items->pluck('product_id')->unique();
            $products = Product::query()
                ->available()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $productIds->count()) {
                throw ValidationException::withMessages([
                    'items' => ['Satu atau lebih produk tidak tersedia.'],
                ]);
            }

            $subtotalCents = 0;
            $itemSnapshots = [];

            foreach ($items as $item) {
                $product = $products->get($item['product_id']);
                $unitPriceCents = (int) round(((float) $product->price) * 100);
                $itemSubtotalCents = $unitPriceCents * $item['quantity'];
                $subtotalCents += $itemSubtotalCents;

                $itemSnapshots[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $this->formatCents($unitPriceCents),
                    'quantity' => $item['quantity'],
                    'note' => $item['note'] ?? null,
                    'subtotal' => $this->formatCents($itemSubtotalCents),
                ];
            }

            $subtotal = $this->formatCents($subtotalCents);
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'table_id' => $data['table_id'],
                'customer_session_id' => $data['customer_session_id'],
                'subtotal' => $subtotal,
                'discount' => '0.00',
                'total' => $subtotal,
                'status' => 'pending_payment',
                'payment_status' => 'unpaid',
                'notes' => $data['notes'] ?? null,
                'transaction_at' => now(),
            ]);

            foreach ($itemSnapshots as $snapshot) {
                $order->items()->create($snapshot);
            }

            return $order->load(['table', 'items.product']);
        });
    }

    private function generateOrderNumber(): string
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $number = 'KT-'.now()->format('ymd').'-'.Str::upper(Str::random(6));

            if (! Order::where('order_number', $number)->exists()) {
                return $number;
            }
        }

        throw new \RuntimeException('Tidak dapat membuat nomor pesanan unik.');
    }

    private function formatCents(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
