<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\TableSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function store(
        Request $request,
        CartService $cart,
        TableSessionService $tables
    ): RedirectResponse {
        $tables->requireCurrent();
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $cart->add(
            $validated['product_id'],
            $validated['quantity'] ?? 1,
            $validated['note'] ?? null
        );

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(
        Request $request,
        int $productId,
        CartService $cart
    ): RedirectResponse {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $cart->update($productId, $validated['quantity'], $validated['note'] ?? null);

        return back();
    }

    public function destroy(int $productId, CartService $cart): RedirectResponse
    {
        $cart->remove($productId);

        return back();
    }
}
