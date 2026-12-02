<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductQuestionController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\SellerReportController;
use App\Http\Controllers\Api\StreamController;
use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Katalog publik (read-only), stream real-time, & webhook payment idempoten
Route::get('catalog', [ProductController::class, 'browse']);
Route::get('products/{id}/reviews', [ReviewController::class, 'forProduct']);
Route::get('products/{id}/questions', [ProductQuestionController::class, 'index']);
Route::get('stream', [StreamController::class, 'events']);
Route::get('realtime/status', [StreamController::class, 'status']);
Route::post('webhooks/payment', [PaymentController::class, 'webhook']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('profile', [AuthController::class, 'profile']);
    Route::post('profile', [AuthController::class, 'updateProfile']);
    Route::put('profile', [AuthController::class, 'updateProfile']);

    Route::middleware('abilities:products:read')->group(function () {
        Route::get('/products', [ProductController::class, 'browse']);
        Route::get('/products/{id}', [ProductController::class, 'read']);
    });

    Route::middleware('abilities:products:create')->group(function () {
        Route::post('/products', [ProductController::class, 'add']);
    });

    Route::middleware('abilities:products:update')->group(function () {
        Route::put('/products/{id}', [ProductController::class, 'edit']);
        Route::post('/products/{id}', [ProductController::class, 'edit']);
    });

    Route::middleware('abilities:products:delete')->group(function () {
        Route::delete('/products/{id}', [ProductController::class, 'delete']);
    });

    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle']);
    Route::post('/products/{id}/questions', [ProductQuestionController::class, 'store']);

    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);

    Route::middleware(['abilities:orders:create', 'throttle:checkout'])->group(function () {
        Route::post('/cart/checkout', [CartController::class, 'checkout']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::post('/payments/qris', [PaymentController::class, 'createQris']);
    });

    Route::middleware('abilities:orders:read')->group(function () {
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']);
        Route::post('/orders/{id}/complete', [OrderController::class, 'complete']);
        Route::post('/orders/{id}/review', [ReviewController::class, 'store']);
    });

    Route::middleware('abilities:orders:update')->group(function () {
        Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus']);
    });

    // Laporan penjualan, ekspor CSV, dan penarikan dana (withdrawal)
    Route::get('/seller/reports', [SellerReportController::class, 'summary']);
    Route::get('/seller/reports/export', [SellerReportController::class, 'exportCsv']);
    Route::get('/withdrawals', [SellerReportController::class, 'withdrawals']);
    Route::post('/withdrawals', [SellerReportController::class, 'requestWithdrawal']);
    Route::patch('/withdrawals/{id}', [SellerReportController::class, 'processWithdrawal']);
});
