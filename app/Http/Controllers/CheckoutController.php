<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Models\Payment;
use App\Services\CartService;
use App\Services\MidtransService;
use App\Services\OrderService;
use App\Services\TableSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Throwable;

class CheckoutController extends Controller
{
    public function store(
        Request $request,
        CartService $cart,
        TableSessionService $tables,
        OrderService $service,
        MidtransService $midtrans
    ): RedirectResponse {
        $validated = $request->validate([
            'payment_method' => ['required', 'in:qris,card'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'checkout_token' => ['required', 'string', 'max:100'],
        ]);

        $sessionKey = 'kedai_iteng.checkout_'.$validated['checkout_token'];

        if (session()->has($sessionKey)) {
            return redirect()->route('payment.show', [
                'orderNumber' => session($sessionKey),
            ]);
        }

        $table = $tables->requireCurrent();
        $lock = Cache::lock('checkout:'.session()->getId().':'.$validated['checkout_token'], 15);

        if (! $lock->get()) {
            return back()->withErrors(['checkout' => 'Checkout sedang diproses. Silakan tunggu.']);
        }

        try {
            $order = DB::transaction(function () use ($validated, $cart, $table, $service) {
                $order = $service->create([
                    'table_id' => $table->id,
                    'customer_session_id' => session()->getId(),
                    'notes' => $validated['notes'] ?? null,
                    'items' => $cart->validatedItems(),
                ]);

                Payment::create([
                    'order_id' => $order->id,
                    'gateway' => 'midtrans',
                    'method' => PaymentMethod::from($validated['payment_method']),
                    'amount' => $order->total,
                    'status' => 'pending',
                ]);

                $order->update(['payment_status' => 'pending']);

                return $order;
            });

            try {
                $transaction = $midtrans->createTransaction($order, $validated['payment_method']);
            } catch (Throwable $exception) {
                DB::transaction(function () use ($order) {
                    $order->update([
                        'status' => 'cancelled',
                        'payment_status' => 'failed',
                    ]);
                    Payment::where('order_id', $order->id)->update(['status' => 'failed']);
                });

                report($exception);

                return back()->withErrors([
                    'checkout' => 'Gateway pembayaran belum dapat dihubungi. Silakan coba lagi.',
                ]);
            }

            $payment = Payment::where('order_id', $order->id)->firstOrFail();
            $payment->update([
                'gateway_order_id' => $order->order_number,
                'raw_response' => $transaction,
            ]);
        } finally {
            $lock->release();
        }

        session()->put($sessionKey, $order->order_number);
        $cart->clear();

        return redirect()->route('payment.show', [
            'orderNumber' => $order->order_number,
        ]);
    }
}
