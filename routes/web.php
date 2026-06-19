<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DataKesehatanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/profil', function () {
    return view('profil');
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/data-kesehatan', function () {
    return view('data-kesehatan');
});

// Admin Routes (Protected with auth middleware)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Laporan Routes
    Route::prefix('laporan')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/create', [LaporanController::class, 'create'])->name('laporan.create');
        Route::post('/', [LaporanController::class, 'store'])->name('laporan.store');
        Route::get('/{id}/edit', [LaporanController::class, 'edit'])->name('laporan.edit');
        Route::put('/{id}', [LaporanController::class, 'update'])->name('laporan.update');
        Route::delete('/{id}', [LaporanController::class, 'destroy'])->name('laporan.destroy');
        Route::get('/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
        Route::get('/export/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
    });

    // Data Kesehatan Routes
    Route::prefix('data-kesehatan')->group(function () {
        Route::get('/', [DataKesehatanController::class, 'index'])->name('data-kesehatan.index');
        Route::get('/create', [DataKesehatanController::class, 'create'])->name('data-kesehatan.create');
        Route::post('/', [DataKesehatanController::class, 'store'])->name('data-kesehatan.store');
        Route::get('/{id}/edit', [DataKesehatanController::class, 'edit'])->name('data-kesehatan.edit');
        Route::put('/{id}', [DataKesehatanController::class, 'update'])->name('data-kesehatan.update');
        Route::delete('/{id}', [DataKesehatanController::class, 'destroy'])->name('data-kesehatan.destroy');
        Route::get('/export/excel', [DataKesehatanController::class, 'exportExcel'])->name('data-kesehatan.export.excel');
        Route::get('/export/pdf', [DataKesehatanController::class, 'exportPdf'])->name('data-kesehatan.export.pdf');
    });

    // User Management Routes
    Route::prefix('user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('user.index');
        Route::get('/create', [UserController::class, 'create'])->name('user.create');
        Route::post('/', [UserController::class, 'store'])->name('user.store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('user.destroy');
    });
});
