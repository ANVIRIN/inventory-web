<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomingItemController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\OutgoingItemController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SI-TIK INVENTORY (Diskominfo Kabupaten Sidoarjo)
|--------------------------------------------------------------------------
*/

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('home');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated Routes (Semua pengguna aktif)
Route::middleware(['auth', 'active_user'])->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Manajemen Perangkat TIK
    Route::resource('items', ItemController::class);

    // 2. Transaksi Pengadaan (Barang Masuk)
    Route::resource('incoming', IncomingItemController::class)->only(['index', 'create', 'store', 'destroy']);

    // 3. Transaksi Distribusi (Barang Keluar)
    Route::resource('outgoing', OutgoingItemController::class)->only(['index', 'create', 'store', 'destroy']);

    // 4. Mutasi Antar Ruangan
    Route::resource('movements', MovementController::class)->only(['index', 'create', 'store', 'destroy']);

    // 5. Peminjaman & Pengembalian Perangkat
    Route::resource('borrowings', BorrowingController::class)->only(['index', 'create', 'store']);
    Route::post('borrowings/{borrowing}/return', [BorrowingController::class, 'returnItem'])->name('borrowings.return');
    Route::post('borrowings/{borrowing}/cancel', [BorrowingController::class, 'cancel'])->name('borrowings.cancel');

    // Placeholders for subsequent phases (Fase 5 Master Data & Reports)
    Route::get('/categories', [DashboardController::class, 'index'])->name('categories.index');
    Route::get('/locations', [DashboardController::class, 'index'])->name('locations.index');
    Route::get('/suppliers', [DashboardController::class, 'index'])->name('suppliers.index');
    Route::get('/activity-logs', [DashboardController::class, 'index'])->name('activity-logs.index');

    // Super Admin Protected Routes
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/settings', [DashboardController::class, 'index'])->name('settings.index');
    });
});