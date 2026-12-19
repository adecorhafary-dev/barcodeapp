<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Order::query()
                ->with(['table', 'user', 'items'])
                ->latest('transaction_at')
                ->paginate(15)
        );
    }

    public function show(Order $order): JsonResponse
    {
        $this->authorize('view', $order);

        return response()->json(
            $order->load(['table', 'user', 'items.product', 'payments'])
        );
    }

    public function updateStatus(
        UpdateOrderStatusRequest $request,
        Order $order,
        OrderStatusService $service
    ): JsonResponse {
        $this->authorize('updateStatus', $order);

        $validated = $request->validated();
        $status = isset($validated['status']) ? OrderStatus::from($validated['status']) : null;
        $paymentStatus = isset($validated['payment_status'])
            ? OrderPaymentStatus::from($validated['payment_status'])
            : null;

        return response()->json($service->update($order, $status, $paymentStatus));
    }
}
