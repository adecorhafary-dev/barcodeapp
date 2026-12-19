<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(string $orderNumber): View
    {
        $order = Order::with(['table', 'items'])
            ->where('order_number', $orderNumber)
            ->where('customer_session_id', session('kedai_iteng.customer_session_id'))
            ->firstOrFail();

        $payment = Payment::where('order_id', $order->id)
            ->where('gateway', 'midtrans')
            ->firstOrFail();

        $raw = $payment->raw_response ?? [];

        return view('customer.payment', [
            'order' => $order,
            'payment' => $payment,
            'snapToken' => $raw['token'] ?? null,
            'snapUrl' => config('midtrans.snap_url'),
            'clientKey' => config('midtrans.client_key'),
        ]);
    }

    public function verify(
        Request $request,
        string $orderNumber,
        MidtransService $midtrans
    ): RedirectResponse {
        $request->validate([
            'checkout_token' => ['required', 'string', 'max:100'],
        ]);

        $order = Order::with(['table', 'items'])
            ->where('order_number', $orderNumber)
            ->where('customer_session_id', session('kedai_iteng.customer_session_id'))
            ->firstOrFail();

        $payment = Payment::where('order_id', $order->id)
            ->where('gateway', 'midtrans')
            ->firstOrFail();

        $status = $midtrans->status($orderNumber);
        $expectedAmount = number_format((float) $payment->amount, 2, '.', '');
        $receivedAmount = number_format((float) ($status['gross_amount'] ?? 0), 2, '.', '');

        if (($status['order_id'] ?? null) !== $orderNumber
            || ($status['transaction_id'] ?? null) === null
            || ! hash_equals($expectedAmount, $receivedAmount)
        ) {
            abort(422, 'Status pembayaran Midtrans tidak valid.');
        }

        $transactionStatus = $status['transaction_status'] ?? 'pending';

        app(\App\Services\PaymentStatusService::class)->apply(
            $payment,
            $transactionStatus,
            $status['transaction_id'] ?? '',
            $status['settlement_time'] ?? null,
            $status['fraud_status'] ?? null
        );

        return redirect()->route('payment.result', [
            'orderNumber' => $orderNumber,
        ]);
    }

    public function result(string $orderNumber): View
    {
        $order = Order::with(['table', 'items'])
            ->where('order_number', $orderNumber)
            ->where('customer_session_id', session('kedai_iteng.customer_session_id'))
            ->firstOrFail();

        return view('customer.payment-result', [
            'order' => $order,
            'state' => match ($order->status->value) {
                'paid', 'processing', 'ready', 'completed' => 'success',
                'expired' => 'expired',
                'cancelled' => 'failed',
                default => 'pending',
            },
        ]);
    }

    public function return(string $orderNumber): RedirectResponse
    {
        return redirect()->route('payment.result', [
            'orderNumber' => $orderNumber,
        ]);
    }
}
