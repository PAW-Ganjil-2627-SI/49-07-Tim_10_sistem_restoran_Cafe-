<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MejaController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/meja');

// Login & logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Harus login (admin & staff): lihat, tambah, ubah
Route::middleware('auth')->group(function () {
    Route::resource('meja', MejaController::class)->except(['show', 'destroy']);

    // Hapus: hanya admin
    Route::delete('/meja/{meja}', [MejaController::class, 'destroy'])
        ->name('meja.destroy')
        ->middleware(RoleMiddleware::class . ':admin');
});
