<?php

namespace App\Http\Controllers\Cashier;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function show(Order $order): View
    {
        return view('cashier.orders.show', [
            'order' => $order->load(['table', 'items', 'payments']),
        ]);
    }

    public function updateStatus(
        Request $request,
        Order $order,
        OrderStatusService $service
    ): RedirectResponse {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    OrderStatus::Processing->value,
                    OrderStatus::Ready->value,
                    OrderStatus::Completed->value,
                ]),
            ],
        ]);

        if ($order->payment_status->value !== 'paid') {
            return back()->withErrors(['status' => 'Pesanan belum terverifikasi sebagai pembayaran berhasil.']);
        }

        $service->update($order, OrderStatus::from($data['status']), null);

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
