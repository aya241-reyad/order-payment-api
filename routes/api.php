<?php

use App\Http\Controllers\Api\Order\OrderController;
use App\Http\Controllers\Api\Payment\PaymentController;
use App\Http\Controllers\Api\User\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::post('register', 'register');
        Route::post('login', 'login');
        Route::post('logout', 'logout')->middleware('auth:api');
    });

    Route::middleware('auth:api')->group(function () {
        Route::apiResource('orders', OrderController::class);

        Route::post('orders/{order}/payments', [PaymentController::class, 'process']);
        Route::get('payments', [PaymentController::class, 'index']);
    });
});
