<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DishController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TableController;
use Illuminate\Support\Facades\Route;

Route::get('/menu', [MenuController::class, 'index']);
Route::get('/tables/{qrToken}', [TableController::class, 'show']);

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/orders', [OrderController::class, 'store'])->middleware('throttle:10,1');
Route::post('/orders/{order}/checkout', [PaymentController::class, 'checkout'])->middleware('throttle:10,1');
Route::get('/payments/verify', [PaymentController::class, 'verify']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/me', [AuthController::class, 'me']);
    Route::middleware('role:keuken,bediening,beheerder')->group(function () {
        Route::get('/orders', [OrderController::class, 'index']);
        Route::patch('/orders/{order}', [OrderController::class, 'updateStatus']);
        Route::patch('/dishes/{dish}', [DishController::class, 'updateAvailability']);
    });
    Route::middleware('role:beheerder')->group(function () {
        Route::get('/tables', [TableController::class, 'index']);
        Route::get('/tables/{table}/qr', [TableController::class, 'qr']);
    });
});
