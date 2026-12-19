<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\QrCodeController as AdminQrCodeController;
use App\Http\Controllers\Api\Admin\TableController as AdminTableController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Customer\MenuController;
use App\Http\Controllers\Api\MidtransWebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'me']);

Route::prefix('v1')->group(function () {
    Route::post('payments/midtrans/notification', [MidtransWebhookController::class, 'handle']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::get('menu', [MenuController::class, 'index']);

    Route::middleware(['auth:sanctum', 'active-user'])->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);

        Route::middleware('role:admin,cashier')->prefix('staff')->group(function () {
            Route::get('orders', [AdminOrderController::class, 'index']);
            Route::get('orders/{order}', [AdminOrderController::class, 'show']);
            Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus']);

            Route::middleware('role:admin')->group(function () {
                Route::apiResource('categories', AdminCategoryController::class)->except(['show']);
                Route::apiResource('products', AdminProductController::class)->except(['show']);
                Route::apiResource('tables', AdminTableController::class)->except(['show']);
                Route::get('tables/{table}/qr/download', [AdminQrCodeController::class, 'download']);
                Route::get('tables/{table}/qr/print', [AdminQrCodeController::class, 'print']);
            });
        });
    });
});
