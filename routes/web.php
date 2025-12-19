<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guest\MenuController;
use App\Http\Controllers\Guest\OrderController as GuestOrderController;
use App\Http\Controllers\Guest\OrderHistoryController as GuestOrderHistoryController;
use App\Http\Controllers\Waiter\DashboardController as WaiterDashboard;
use App\Http\Controllers\Waiter\ProductController as WaiterProductController;
use App\Http\Controllers\Waiter\OrderController as WaiterOrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\WaiterController as AdminWaiterController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;


// 1. GUEST
// Halaman Utama: Daftar Menu
Route::get('/', [MenuController::class, 'index'])->name('menu.index');
// Proses Submit Order (Rate Limited)
Route::post('/order', [GuestOrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('order.store');
// Halaman Riwayat Pesanan
Route::get('/history', [GuestOrderHistoryController::class, 'index'])->name('order.history');

// 2. STAFF
Route::middleware(['auth', 'waiter'])->prefix('waiterx')->name('waiter.')->group(function () {

    //1. Dashboard Utama
    Route::get('/dashboard', [WaiterDashboard::class, 'index'])->name('dashboard');

    //2. Manajemen Produk
    Route::resource('products', WaiterProductController::class);

    //3. Monitoring Order
    Route::get('/orders', [WaiterOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/history', [WaiterOrderController::class, 'history'])->name('orders.history');
    Route::delete('/orders/{order}', [WaiterOrderController::class, 'destroy'])->name('orders.destroy');
    Route::patch('/orders/{order}/pay', [WaiterOrderController::class, 'markPaid'])->name('orders.markPaid');
    Route::get('/orders/{order}/print', [WaiterOrderController::class, 'print'])->name('orders.print');
});

// 3. ADMIN
Route::middleware(['auth', 'admin'])->prefix('adminx')->name('admin.')->group(function () {

    // 1. Dashboard Utama
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // 2. Manajemen Akun Waiter
    Route::resource('waiters', AdminWaiterController::class);

    // 3. Manajemen Produk
    Route::resource('products', AdminProductController::class);

    // 4. Monitoring Order
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/history', [AdminOrderController::class, 'history'])->name('orders.history');
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
    Route::patch('/orders/{order}/pay', [AdminOrderController::class, 'markPaid'])->name('orders.markPaid');
    Route::get('/orders/{order}/print', [AdminOrderController::class, 'print'])->name('orders.print');
});

require __DIR__ . '/auth.php';