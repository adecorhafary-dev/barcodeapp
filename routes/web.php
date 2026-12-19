<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerPageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TableController as AdminTableController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Cashier\OrderController as CashierOrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [CustomerPageController::class, 'home'])->name('home');
Route::get('/table/{token}', [CustomerPageController::class, 'scan'])->name('table.scan');
Route::get('/menu', [CustomerPageController::class, 'menu'])->name('menu');
Route::get('/menu/{slug}', [CustomerPageController::class, 'product'])->name('products.show');
Route::get('/keranjang', [CustomerPageController::class, 'cart'])->name('cart');
Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{productId}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::get('/checkout', [CustomerPageController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/payment/{orderNumber}', [PaymentController::class, 'show'])->name('payment.show');
Route::post('/payment/{orderNumber}/verify', [PaymentController::class, 'verify'])->name('payment.verify');
Route::get('/payment/{orderNumber}/result', [PaymentController::class, 'result'])->name('payment.result');
Route::get('/payment/{orderNumber}/return', [PaymentController::class, 'return'])->name('payment.return');
Route::get('/pesanan', [CustomerPageController::class, 'latestOrder'])->name('order.status');
Route::get('/pesanan/{orderNumber}', [CustomerPageController::class, 'orderStatus'])->name('order.status.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'create'])->name('login');
    Route::post('/login', [WebAuthController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

Route::middleware(['auth', 'active-user'])->group(function () {
    Route::post('/logout', [WebAuthController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('categories', AdminCategoryController::class)->except(['create', 'edit', 'show']);
        Route::resource('products', AdminProductController::class)->except(['create', 'edit', 'show']);
        Route::resource('tables', AdminTableController::class)->except(['create', 'edit', 'show']);
        Route::post('tables/{table}/regenerate', [AdminTableController::class, 'regenerate'])->name('tables.regenerate');
        Route::get('tables/{table}/qr/download', [AdminTableController::class, 'download'])->name('tables.qr.download');
        Route::get('tables/{table}/qr/print', [AdminTableController::class, 'print'])->name('tables.qr.print');
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::resource('accounts', AdminAccountController::class)
            ->except(['create', 'edit', 'show'])
            ->parameters(['accounts' => 'user']);
        Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [AdminReportController::class, 'export'])->name('reports.export');
    });

    Route::middleware('role:cashier')->prefix('cashier')->name('cashier.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'cashier'])->name('dashboard');
        Route::get('/orders/poll', [DashboardController::class, 'poll'])->name('orders.poll');
        Route::get('/orders/{order}', [CashierOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [CashierOrderController::class, 'updateStatus'])->name('orders.status');
    });
});
