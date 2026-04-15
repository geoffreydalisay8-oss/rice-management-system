<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Models\Rice;
use App\Models\Order;
use App\Models\Payment;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'rice_list' => Rice::all(), // For Inventory table & Order dropdown
        'all_orders' => Order::with('rice')->latest()->get(), // For Orders table
        'payments' => Payment::with('order.rice')->latest()->get() // For Payment history
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';




Route::middleware(['auth'])->group(function () {

   // Inventory List & Store
    Route::get('/rices', [RiceController::class, 'index']);
    Route::post('/rices/store', [RiceController::class, 'store']);

    // Edit Logic
    Route::get('/rices/edit/{id}', [RiceController::class, 'edit']);
    Route::post('/rices/update/{id}', [RiceController::class, 'update']);

    // Delete Logic
    Route::delete('/rices/delete/{id}', [RiceController::class, 'destroy']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/create', [OrderController::class, 'create']);
    Route::post('/orders/store', [OrderController::class, 'store']);


    // Payment Processing
    Route::post('/payments/process/{order_id}', [PaymentController::class, 'process']);
    
    // History Display
    Route::get('/payments/history', [PaymentController::class, 'history']);
});