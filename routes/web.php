<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ProductUnitController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CashController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.index');

Route::middleware(['auth'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('units', UnitController::class);
    Route::resource('product-images', ProductImageController::class);
    Route::resource('product_units', ProductUnitController::class);
    Route::get('product_units/data', [ProductUnitController::class, 'getData'])->name('product_units.data');
    Route::resource('customers', CustomerController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('transactions', TransactionController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('cash', [CashController::class, 'index'])->name('cash.index');
    Route::get('cash/data', [CashController::class, 'getData'])->name('cash.data');
    Route::post('cash/store', [CashController::class, 'store'])->name('cash.store');
    Route::put('cash/update/{id}', [CashController::class, 'update'])->name('cash.update');
    Route::delete('cash/delete/{id}', [CashController::class, 'destroy'])->name('cash.delete');
});

Route::middleware(['auth'])->group(function () {
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/data', [TransactionController::class, 'getData'])->name('transactions.data');
});

require __DIR__ . '/auth.php';
