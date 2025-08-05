<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return redirect('restaurants');
    });
    Route::resource('restaurants', App\Http\Controllers\RestaurantController::class)->only(['index', 'show']);
    Route::resource('orders', App\Http\Controllers\OrderController::class)->only(['index', 'store']);
    Route::get('orders/{order}/boleta', [App\Http\Controllers\OrderController::class, 'boleta'])->name('orders.boleta');
    Route::get('orders/{order}/xml', [App\Http\Controllers\OrderController::class, 'xml'])->name('orders.xml');
});
