<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShoeProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Shoe Product
    Route::get('/shoe/index', [ShoeProductController::class, 'index'])->name('shoe.index');
    Route::get('/shoe/create', [ShoeProductController::class, 'create'])->name('shoe.create');
    Route::post('/shoe/store', [ShoeProductController::class, 'store'])->name('shoe.store');
    Route::get('/shoe/edit/{id}', [ShoeProductController::class, 'edit'])->name('shoe.edit');
    Route::put('/shoe/update/{id}', [ShoeProductController::class, 'update'])->name('shoe.update');
    Route::delete('/shoe/delete/{id}', [ShoeProductController::class, 'destroy'])->name('shoe.delete');

    // Order
    Route::get('/order/index', [OrderController::class, 'index'])->name('order.index');
    Route::get('/order/create', [OrderController::class, 'create'])->name('order.create');
    Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
    Route::get('/order/edit/{id}', [OrderController::class, 'edit'])->name('order.edit');
    Route::put('/order/update/{id}', [OrderController::class, 'update'])->name('order.update');
    Route::delete('/order/delete/{id}', [OrderController::class, 'destroy'])->name('order.delete');

    // Payment
    Route::get('/payment/index', [PaymentController::class, 'index'])->name('payment.index');
    Route::get('/payment/create', [PaymentController::class, 'create'])->name('payment.create');
    Route::post('/payment/store', [PaymentController::class, 'store'])->name('payment.store');
    Route::get('/payment/edit/{id}', [PaymentController::class, 'edit'])->name('payment.edit');
    Route::put('/payment/update/{id}', [PaymentController::class, 'update'])->name('payment.update');
    Route::delete('/payment/delete/{id}', [PaymentController::class, 'destroy'])->name('payment.delete');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
