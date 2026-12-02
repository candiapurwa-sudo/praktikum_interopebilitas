<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\StreamController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Katalog publik (read-only) & stream real-time SSE
Route::get('catalog', [ProductController::class, 'browse']);
Route::get('stream', [StreamController::class, 'events']);
Route::get('realtime/status', [StreamController::class, 'status']);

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

    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);

    Route::middleware('abilities:orders:create')->group(function () {
        Route::post('/cart/checkout', [CartController::class, 'checkout']);
        Route::post('/orders', [OrderController::class, 'store']);
    });

    Route::middleware('abilities:orders:read')->group(function () {
        Route::get('/orders', [OrderController::class, 'index']);
    });

    Route::middleware('abilities:orders:update')->group(function () {
        Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus']);
    });
});
