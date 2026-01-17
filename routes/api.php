<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {

    // Auth Routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        // Cart Routes
        Route::post('/cart/items', [CartController::class, 'addItem']);
        Route::get('/cart', [CartController::class, 'getCart']);
        Route::put('/cart/items/{product_id}', [CartController::class, 'updateItem']);
        Route::delete('/cart/items/{product_id}', [CartController::class, 'removeItem']);

        // Checkout
        Route::post('/cart/checkout', [CheckoutController::class, 'checkout']);
    });

});
