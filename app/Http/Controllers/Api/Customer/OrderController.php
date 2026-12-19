<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\ShowOrderRequest;
use App\Http\Requests\Api\Customer\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, OrderService $service): JsonResponse
    {
        $order = $service->create($request->validated());

        return response()->json($order, 201);
    }

    public function show(
        ShowOrderRequest $request,
        string $orderNumber
    ): JsonResponse {
        $order = Order::query()
            ->with(['table', 'items.product'])
            ->where('order_number', $orderNumber)
            ->where('customer_session_id', $request->validated()['customer_session_id'])
            ->firstOrFail();

        return response()->json($order);
    }
}
