<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;


Route::get('/', function () {
    return view('welcome');
});

Route::prefix('api')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->group(function () {
        Route::post('/users/reset-password', [UserController::class, 'resetPassword']);
        Route::put('/users/update-profile', [UserController::class, 'updateProfile']);
        Route::post('/customers/activate-all', [UserController::class, 'activateAll']);
        Route::post('/customers/deactivate-all', [UserController::class, 'deactivateAll']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus']);
        Route::get('/orders/{orderId}/status-history', [OrderController::class, 'getStatusHistory']);
        Route::get('/products', [ProductController::class, 'index']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'delete']);
        Route::get('/products/{id}',[ProductController::class, 'show']);


    });
