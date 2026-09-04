<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomingItemController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\OutgoingItemController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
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

    // Global Search (Ctrl + K AJAX Endpoint)
    Route::get('/search', [SearchController::class, 'search'])->name('global.search');

    // 1. Manajemen Perangkat TIK & QR Code
    Route::get('items/{item}/print-label', [ItemController::class, 'printLabel'])->name('items.print-label');
    Route::get('items/{item}/download-qr', [ItemController::class, 'downloadQrCode'])->name('items.download-qr');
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

    // 6. Master Data Management
    Route::resource('categories', CategoryController::class);
    Route::resource('locations', LocationController::class);
    Route::resource('suppliers', SupplierController::class);

    // 7. Pusat Laporan & Ekspor (PDF, Excel, Print)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');

    // 8. Audit Activity Logs (Audit Trail)
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    // 9. Super Admin Protected Routes (User Management & System Settings)
    Route::middleware('role:super_admin')->group(function () {
        // User Management
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        // System Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});