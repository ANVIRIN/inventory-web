<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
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

    // Placeholders for subsequent phases to prevent RouteNotFoundException
    Route::get('/items', [DashboardController::class, 'index'])->name('items.index');
    Route::get('/categories', [DashboardController::class, 'index'])->name('categories.index');
    Route::get('/locations', [DashboardController::class, 'index'])->name('locations.index');
    Route::get('/suppliers', [DashboardController::class, 'index'])->name('suppliers.index');
    Route::get('/incoming', [DashboardController::class, 'index'])->name('incoming.index');
    Route::get('/outgoing', [DashboardController::class, 'index'])->name('outgoing.index');
    Route::get('/movements', [DashboardController::class, 'index'])->name('movements.index');
    Route::get('/borrowings', [DashboardController::class, 'index'])->name('borrowings.index');
    Route::get('/activity-logs', [DashboardController::class, 'index'])->name('activity-logs.index');

    // Super Admin Protected Routes
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/settings', [DashboardController::class, 'index'])->name('settings.index');
    });
});