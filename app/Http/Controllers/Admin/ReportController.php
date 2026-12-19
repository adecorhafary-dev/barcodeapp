<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with(['table'])
            ->where('payment_status', 'paid')
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('transaction_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('transaction_at', '<=', $request->date_to))
            ->latest('transaction_at')
            ->paginate(15)
            ->withQueryString();

        $topProducts = OrderItem::selectRaw(
            'product_name, SUM(quantity) as quantity, SUM(subtotal) as revenue'
        )
            ->groupBy('product_name')
            ->orderByDesc('quantity')
            ->limit(10)
            ->get();

        return view('admin.reports.index', [
            'orders' => $orders,
            'topProducts' => $topProducts,
        ]);
    }

    public function export(Request $request): Response
    {
        $orders = Order::with('table')
            ->where('payment_status', 'paid')
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('transaction_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('transaction_at', '<=', $request->date_to))
            ->latest('transaction_at')
            ->get();

        $csv = "Nomor Pesanan,Tanggal,Meja,Subtotal,Diskon,Total,Status\n";
        foreach ($orders as $order) {
            $csv .= implode(',', [
                $order->order_number,
                $order->transaction_at->format('Y-m-d H:i'),
                $order->table->table_number,
                $order->subtotal,
                $order->discount,
                $order->total,
                $order->status->value,
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-kedai-iteng.csv"',
        ]);
    }
}
