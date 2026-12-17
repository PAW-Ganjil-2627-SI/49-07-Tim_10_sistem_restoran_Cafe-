<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\SupplierController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// Login & logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Semua halaman di bawah ini wajib login (admin & staff)
Route::middleware('auth')->group(function () {
    // Beranda: pintu masuk ke semua modul
    Route::get('/', [BerandaController::class, 'index'])->name('beranda');

    // ===== Modul Buku Menu (M. Rafi Shofiyullah) =====
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/tambah', [MenuController::class, 'create'])->name('menu.create');
    Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
    Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])
        ->name('menu.destroy')
        ->middleware(RoleMiddleware::class . ':admin');

    // ===== Modul Master Meja & Area (Muhammad Farrel Irhab Kesuma) =====
    Route::resource('meja', MejaController::class)->except(['show', 'destroy']);
    Route::delete('/meja/{meja}', [MejaController::class, 'destroy'])
        ->name('meja.destroy')
        ->middleware(RoleMiddleware::class . ':admin');

    // ===== Modul Supplier (Azis) =====
    Route::resource('suppliers', SupplierController::class);
});