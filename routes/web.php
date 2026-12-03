<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function () {
    return redirect('/menu');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::middleware(['auth', RoleMiddleware::class . ':admin,staff'])->group(function () {
    Route::get('/menu', [MenuController::class, 'index']);
    Route::get('/menu/tambah', [MenuController::class, 'create']);
    Route::post('/menu', [MenuController::class, 'store']);
    Route::get('/menu/{id}/edit', [MenuController::class, 'edit']);
    Route::put('/menu/{id}', [MenuController::class, 'update']);
});

Route::delete('/menu/{id}', [MenuController::class, 'destroy'])
    ->middleware(['auth', RoleMiddleware::class . ':admin']);
