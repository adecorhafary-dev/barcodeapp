<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const KEY = 'kedai_iteng.cart';

    public function items(): array
    {
        return Session::get(self::KEY, []);
    }

    public function add(int $productId, int $quantity = 1, ?string $note = null): void
    {
        $product = Product::query()->available()->findOrFail($productId);
        $cart = $this->items();
        $existing = $cart[$productId] ?? ['quantity' => 0, 'note' => null];
        $cart[$productId] = [
            'product_id' => $product->id,
            'quantity' => min(99, $existing['quantity'] + $quantity),
            'note' => $note ?? $existing['note'],
        ];
        Session::put(self::KEY, $cart);
    }

    public function update(int $productId, int $quantity, ?string $note = null): void
    {
        $cart = $this->items();

        if (! isset($cart[$productId])) {
            throw ValidationException::withMessages(['cart' => ['Produk tidak ada di keranjang.']]);
        }

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId]['quantity'] = min(99, $quantity);
            $cart[$productId]['note'] = $note;
        }

        Session::put(self::KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->items();
        unset($cart[$productId]);
        Session::put(self::KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::KEY);
    }

    public function validatedItems(): array
    {
        $cart = $this->items();

        if ($cart === []) {
            throw ValidationException::withMessages(['cart' => ['Keranjang kosong.']]);
        }

        return collect($cart)->map(fn ($item) => [
            'product_id' => (int) $item['product_id'],
            'quantity' => (int) $item['quantity'],
            'note' => $item['note'] ?? null,
        ])->values()->all();
    }
}
