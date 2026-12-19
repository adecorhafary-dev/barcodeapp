<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\CartService;
use App\Services\TableSessionService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerPageController extends Controller
{
    public function scan(
        string $token,
        TableSessionService $tables
    ): RedirectResponse {
        $tables->resolve($token);

        return redirect()->route('menu');
    }

    public function home(
        Request $request,
        TableSessionService $tables
    ): View {
        return view('customer.home', [
            'products' => $this->productArrays(
                Product::with('category')->available()->featured()->latest()->take(3)->get()
            ),
            'table' => $tables->current()?->table_number,
        ]);
    }

    public function menu(
        Request $request,
        TableSessionService $tables
    ): View {
        $products = Product::with('category')
            ->available()
            ->whereHas('category', fn ($q) => $q->active())
            ->when($request->filled('search'), fn ($q) => $q->where(
                'name',
                'like',
                '%'.$request->string('search').'%'
            ))
            ->when($request->filled('category'), fn ($q) => $q->whereHas(
                'category',
                fn ($category) => $category->where('slug', $request->string('category'))
            ))
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        return view('customer.menu', [
            'products' => $this->productArrays($products),
            'categories' => Category::active()->orderBy('name')->get(),
            'table' => $tables->current()?->table_number,
        ]);
    }

    public function product(
        string $slug,
        TableSessionService $tables
    ): View {
        $product = Product::with('category')
            ->available()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('customer.product', [
            'product' => $this->productArray($product),
            'table' => $tables->current()?->table_number,
        ]);
    }

    public function cart(
        TableSessionService $tables,
        CartService $cart
    ): View {
        $items = $this->cartItems($cart);

        return view('customer.cart', [
            'table' => $tables->requireCurrent()->table_number,
            'products' => $items,
            'subtotal' => collect($items)->sum('subtotal'),
        ]);
    }

    public function checkout(
        TableSessionService $tables,
        CartService $cart
    ): View {
        $items = $this->cartItems($cart);

        if ($items === []) {
            return redirect()->route('cart')->withErrors(['cart' => 'Keranjang kosong.']);
        }

        return view('customer.checkout', [
            'table' => $tables->requireCurrent()->table_number,
            'products' => $items,
            'subtotal' => collect($items)->sum('subtotal'),
        ]);
    }

    public function orderStatus(
        string $orderNumber,
        TableSessionService $tables
    ): View {
        $order = \App\Models\Order::with(['table', 'items'])
            ->where('order_number', $orderNumber)
            ->where('customer_session_id', session('kedai_iteng.customer_session_id'))
            ->firstOrFail();

        return view('customer.order-status', [
            'order' => $order,
            'table' => $tables->current()?->table_number,
            'products' => $order->items->map(fn ($item) => [
                'name' => $item->product_name,
                'price' => (float) $item->unit_price,
                'quantity' => $item->quantity,
                'subtotal' => (float) $item->subtotal,
            ]),
        ]);
    }

    public function latestOrder(): \Illuminate\Http\RedirectResponse
    {
        $order = \App\Models\Order::where(
            'customer_session_id',
            session('kedai_iteng.customer_session_id')
        )
            ->latest('transaction_at')
            ->first();

        if (! $order) {
            return redirect()->route('menu');
        }

        return redirect()->route('order.status.show', [
            'orderNumber' => $order->order_number,
        ]);
    }

    private function cartItems(CartService $cart): array
    {
        $stored = collect($cart->items());
        $products = Product::available()->whereIn('id', $stored->keys())->get()->keyBy('id');

        return $stored->map(function ($item, $id) use ($products) {
            $product = $products->get((int) $id);

            if (! $product) {
                return null;
            }

            $price = (float) $product->price;

            return [
                ...$this->productArray($product),
                'quantity' => (int) $item['quantity'],
                'note' => $item['note'] ?? null,
                'subtotal' => $price * (int) $item['quantity'],
            ];
        })->filter()->values()->all();
    }

    private function productArrays($products): array
    {
        return $products->map(fn ($product) => $this->productArray($product))->all();
    }

    private function productArray(Product $product): array
    {
        return [
            'id' => $product->id,
            'slug' => $product->slug,
            'name' => $product->name,
            'category' => $product->category->name,
            'price' => (float) $product->price,
            'description' => $product->description,
            'image' => $product->imageUrl(),
            'badge' => $product->is_featured ? 'Favorit' : '',
        ];
    }
}
