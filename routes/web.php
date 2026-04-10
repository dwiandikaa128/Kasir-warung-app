<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AdminActivityController;
use App\Http\Controllers\UnitController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard redirects to Cashier
    Route::get('/', fn() => redirect()->route('cashier.index'));

    // Cashier
    Route::get('/cashier', [CashierController::class, 'index'])->name('cashier.index');
    Route::post('/cashier/cart/add', [CashierController::class, 'addToCart'])->name('cashier.cart.add');
    Route::put('/cashier/cart/update', [CashierController::class, 'updateCart'])->name('cashier.cart.update');
    Route::delete('/cashier/cart/remove', [CashierController::class, 'removeFromCart'])->name('cashier.cart.remove');
    Route::delete('/cashier/cart/clear', [CashierController::class, 'clearCart'])->name('cashier.cart.clear');
    Route::post('/cashier/checkout', [CashierController::class, 'checkout'])->name('cashier.checkout');

    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Units
    Route::resource('units', UnitController::class)->except(['show']);

    // Products
    Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
    Route::resource('products', ProductController::class)->except(['show']);

    // Receipt
    Route::get('/receipt/{transaction}', [ReceiptController::class, 'show'])->name('receipt.show');
    Route::get('/receipt/{transaction}/pdf', [ReceiptController::class, 'pdf'])->name('receipt.pdf');

    // Debts
    Route::get('/debts', [DebtController::class, 'index'])->name('debts.index');
    Route::get('/debts/{transaction}', [DebtController::class, 'show'])->name('debts.show');
    Route::post('/debts/{transaction}/pay', [DebtController::class, 'pay'])->name('debts.pay');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.exportPdf');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.exportExcel');

    // Admin Activity
    Route::get('/admin-activity', [AdminActivityController::class, 'index'])->name('admin-activity.index');
    Route::get('/admin-activity/export-excel', [AdminActivityController::class, 'exportExcel'])->name('admin-activity.exportExcel');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
});
