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

    // Manajemen Kategori Barang
    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Manajemen Data Barang
    Route::get('/barang', [ProductController::class, 'index'])->name('products.index');
    Route::get('/barang/tambah', [ProductController::class, 'create'])->name('products.create');
    Route::post('/barang', [ProductController::class, 'store'])->name('products.store');
    Route::get('/barang/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/barang/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/barang/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Transaksi Kasir
    Route::get('/kasir', [CashierController::class, 'index'])->name('cashier.index');
    Route::post('/kasir/checkout', [CashierController::class, 'checkout'])->name('cashier.checkout');

    // Riwayat Transaksi & Cetak Nota Thermal
    Route::get('/riwayat-transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/riwayat-transaksi/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/riwayat-transaksi/{transaction}/nota', [TransactionController::class, 'receipt'])->name('transactions.receipt');

    // Laporan Penjualan
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

    // Pengaturan Toko & Backup Database
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
    Route::get('/pengaturan/backup', [SettingController::class, 'backup'])->name('settings.backup');
});
