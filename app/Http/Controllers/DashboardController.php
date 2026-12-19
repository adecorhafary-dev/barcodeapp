<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function redirect(Request $request)
    {
        return $request->user()->role->value === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('cashier.dashboard');
    }

    public function admin(): View
    {
        $paid = Order::where('payment_status', 'paid');

        $sales = (clone $paid)->sum('total');
        $transactions = (clone $paid)->count();
        $orders = Order::count();
        $products = Product::count();

        $daily = Order::where('payment_status', 'paid')
            ->where('transaction_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(transaction_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = \App\Models\OrderItem::selectRaw(
            'product_name, SUM(quantity) as quantity, SUM(subtotal) as revenue'
        )
            ->groupBy('product_name')
            ->orderByDesc('quantity')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => compact('sales', 'transactions', 'orders', 'products'),
            'daily' => $daily,
            'topProducts' => $topProducts,
            'recent' => Order::with(['table', 'payments'])
                ->latest('transaction_at')
                ->limit(8)
                ->get(),
        ]);
    }

    public function cashier(): View
    {
        $orders = Order::with(['table', 'items'])
            ->whereIn('status', [
                OrderStatus::Paid->value,
                OrderStatus::Processing->value,
                OrderStatus::Ready->value,
            ])
            ->latest('transaction_at')
            ->paginate(15);

        return view('cashier.dashboard', [
            'orders' => $orders,
            'newCount' => Order::where('status', OrderStatus::Paid->value)
                ->where('created_at', '>=', now()->subMinutes(5))
                ->count(),
        ]);
    }

    public function poll(Request $request)
    {
        $seen = collect(explode(',', (string) $request->input('seen', '')))
            ->filter()
            ->map(fn ($id) => (int) $id);

        $orders = Order::with(['table'])
            ->where('status', OrderStatus::Paid->value)
            ->when($seen->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $seen))
            ->latest('transaction_at')
            ->limit(10)
            ->get();

        return response()->json([
            'count' => $orders->count(),
            'orders' => $orders->map(fn ($order) => [
                'id' => $order->id,
                'number' => $order->order_number,
                'table' => $order->table->table_number,
                'total' => (float) $order->total,
                'time' => $order->transaction_at->diffForHumans(),
            ]),
        ]);
    }
}
