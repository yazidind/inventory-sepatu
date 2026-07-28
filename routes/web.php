<?php

use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DokuWebhookController;
use App\Http\Controllers\EcommerceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrmController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Public Guest Routes & Auth
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'loginCustomer'])->name('login');
    Route::get('/login/customer', [AuthController::class, 'loginCustomer'])->name('login.customer');
    Route::get('/login/admin', [AuthController::class, 'loginAdmin'])->name('login.admin');
    Route::get('/auth/google', [AuthController::class, 'redirect'])->name('oauth.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'callback'])->name('oauth.callback');
    Route::post('/auth/demo-login', [AuthController::class, 'demoLogin'])->name('oauth.demo');
});

// DOKU Jokul Webhook Callback Endpoint (Public API)
Route::post('/api/doku/callback', [DokuWebhookController::class, 'handle'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('api.doku.webhook');

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    // ==========================================
    // 🏢 SECTION INTERNAL STAFF (Role: admin)
    // ==========================================
    Route::middleware('role:admin')->group(function (): void {
        Route::get('/pencatatan', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/pencatatan/sepatu', [InventoryController::class, 'store'])->name('inventory.store');
        Route::post('/pencatatan/sepatu/{shoe}/mutasi', [InventoryController::class, 'movement'])->name('inventory.movement');
        Route::delete('/pencatatan/sepatu/{shoe}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/export', [ReportController::class, 'exportCsv'])->name('reports.export');

        Route::get('/komunikasi', [CommunicationController::class, 'index'])->name('communications.index');
        Route::post('/komunikasi', [CommunicationController::class, 'store'])->name('communications.store');
        Route::post('/komunikasi/stok-minimum', [CommunicationController::class, 'lowStock'])->name('communications.low-stock');
        Route::post('/komunikasi/{notification}/sent', [CommunicationController::class, 'sent'])->name('communications.sent');

        Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
        Route::post('/tracking', [TrackingController::class, 'store'])->name('tracking.store');

        Route::get('/crm', [CrmController::class, 'index'])->name('crm.index');
        Route::post('/crm/orders/{order}/send-wa', [CrmController::class, 'sendWa'])->name('crm.send-wa');

        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::post('/customers/{customer}/minio', [CustomerController::class, 'uploadMinio'])->name('customers.minio');
    });

    // ==========================================
    // 🛍️ SECTION CUSTOMER USER (Role: customer)
    // ==========================================
    Route::middleware('role:customer')->group(function (): void {
        Route::get('/ecommerce', [EcommerceController::class, 'index'])->name('ecommerce.index');
        Route::get('/ecommerce/checkout', [EcommerceController::class, 'checkoutView'])->name('ecommerce.checkout');
        Route::get('/ecommerce/orders', [EcommerceController::class, 'ordersView'])->name('ecommerce.orders');
        Route::post('/ecommerce', [EcommerceController::class, 'store'])->name('ecommerce.store');

        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments/check', [PaymentController::class, 'checkVirtualAccount'])->name('payments.check');
    });
});
