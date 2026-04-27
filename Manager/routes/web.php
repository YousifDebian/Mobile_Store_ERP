<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('can:view-dashboard');

    Route::middleware('can:manage-products')->group(function () {
        Route::resource('products', ProductController::class);
        Route::put('/products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
    });

    Route::middleware('can:manage-orders')->group(function () {
        Route::resource('orders', OrderController::class);
        Route::put('/orders/{id}/restore', [OrderController::class, 'restore'])->name('orders.restore');
    });

    Route::resource('users', UserController::class);
    Route::put('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
});

require __DIR__.'/auth.php';
