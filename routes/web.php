<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\OrderHistoryController;

// Public Routes
Route::get('/', [OrderController::class, 'index'])->name('home');
Route::post('/order/store', [OrderController::class, 'store']);
Route::get('/payment/{kode}', [PaymentController::class, 'index'])->name('payment');
Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
Route::get('/nota/{kode}', [NotaController::class, 'show'])->name('nota');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/menu', App\Http\Controllers\Admin\MenuController::class);
    Route::resource('/tables', App\Http\Controllers\Admin\TableController::class);
    Route::post('/tables/{table}/regenerate-qr', [App\Http\Controllers\Admin\TableController::class, 'regenerateQr'])->name('tables.regenerate-qr');
});

// Owner Routes
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Owner\DashboardController::class, 'index'])->name('dashboard');
});

// Kasir Routes
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/orders', [App\Http\Controllers\Kasir\OrderController::class, 'index'])->name('orders');
    Route::put('/orders/{kode}/status', [App\Http\Controllers\Kasir\OrderController::class, 'updateStatus'])->name('orders.update-status');
});
Route::get('/redirect', [App\Http\Controllers\RedirectController::class, 'index'])->name('redirect');
// QR Code - Pesan dari meja
Route::get('/meja/{token}', function ($token) {
    $table = App\Models\Table::where('qr_token', $token)->firstOrFail();
    $menus = App\Models\Menu::all();
    return view('order', compact('table', 'menus'));
})->name('menu.table');
Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
Route::put('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
// Kasir Routes (Role: kasir)
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/orders', [App\Http\Controllers\Kasir\OrderController::class, 'index'])->name('orders');
    Route::put('/orders/{kode}/status', [App\Http\Controllers\Kasir\OrderController::class, 'updateStatus'])->name('orders.update-status');
});

// Public Routes
Route::get('/', [OrderController::class, 'index'])->name('home');
Route::get('/orders/history', [OrderHistoryController::class, 'index'])->name('orders.history'); // TAMBAHKAN INI
Route::post('/order/store', [OrderController::class, 'store']);
Route::get('/payment/{kode}', [PaymentController::class, 'index'])->name('payment');
Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
Route::get('/nota/{kode}', [NotaController::class, 'show'])->name('nota');
// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/menu', App\Http\Controllers\Admin\MenuController::class);
    Route::resource('/tables', App\Http\Controllers\Admin\TableController::class);
    Route::post('/tables/{table}/regenerate-qr', [App\Http\Controllers\Admin\TableController::class, 'regenerateQr'])->name('tables.regenerate-qr');
    
    // TAMBAHKAN INI - User Management
    Route::resource('/users', App\Http\Controllers\Admin\UserManageController::class);
    
    // Settings
    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
});
require __DIR__.'/auth.php';