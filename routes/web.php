<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/barang', [ProductController::class, 'index'])->name('products.index');
    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/kasir', [CashierController::class, 'index'])->name('cashier.index');
    Route::get('/riwayat-transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
});
