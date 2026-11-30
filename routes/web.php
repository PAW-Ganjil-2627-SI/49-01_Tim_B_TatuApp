<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TopikController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Guest (belum login: Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Sudah login (Admin & User)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Hak akses khusus ADMIN (Create, Edit, Delete)
    Route::middleware('role:admin')->group(function () {
        Route::get('/topik/create', [TopikController::class, 'create'])->name('topik.create');
        Route::post('/topik', [TopikController::class, 'store'])->name('topik.store');
        Route::get('/topik/{topik}/edit', [TopikController::class, 'edit'])->name('topik.edit');
        Route::put('/topik/{topik}', [TopikController::class, 'update'])->name('topik.update');
        Route::delete('/topik/{topik}', [TopikController::class, 'destroy'])->name('topik.destroy');
    });

    // Bisa diakses ADMIN maupun USER (Lihat & Cari data)
    Route::get('/topik', [TopikController::class, 'index'])->name('topik.index');
});