<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===============================
// HALAMAN PELANGGAN
// ===============================

// Halaman utama / katalog menu
Route::get('/', [OrderController::class, 'index'])
    ->name('customer.index');

// Checkout pesanan
Route::post('/checkout', [OrderController::class, 'store'])
    ->name('customer.checkout');


// ===============================
// DASHBOARD ADMIN
// ===============================

// Dashboard utama
Route::get('/dashboard', [OrderController::class, 'adminDashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// ===============================
// ROUTE ADMIN
// ===============================

Route::middleware('auth')->group(function () {

    // -------------------------------
    // Profile
    // -------------------------------

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // -------------------------------
    // Admin Dashboard
    // -------------------------------

    Route::get('/admin/dashboard', [OrderController::class, 'adminDashboard'])
        ->name('admin.dashboard');


    // -------------------------------
    // Update Status Pesanan
    // -------------------------------

    Route::patch('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.updateStatus');


    // -------------------------------
    // CRUD Makanan
    // -------------------------------

    Route::resource('/admin/foods', FoodController::class);
});


// ===============================
// AUTH BREEZE
// ===============================

require __DIR__.'/auth.php';