<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MidtransNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(
        Request $request,
        MidtransNotificationService $service
    ): JsonResponse {
        $notification = $service->handle($request->all());

        return response()->json([
            'status' => 'ok',
            'notification_id' => $notification->notification_id,
        ]);
    }
}
