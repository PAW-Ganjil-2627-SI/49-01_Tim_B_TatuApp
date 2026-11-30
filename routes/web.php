<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TopikController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\TemaController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('topik.index');
    }
    return redirect()->route('login');
})->name('home');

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

    // Hak akses khusus ADMIN (Create, Edit, Delete Topik, Dosen, & Mahasiswa)
    Route::middleware('role:admin')->group(function () {
        // Modul Topik (Alika)
        Route::get('/topik/create', [TopikController::class, 'create'])->name('topik.create');
        Route::post('/topik', [TopikController::class, 'store'])->name('topik.store');
        Route::get('/topik/{topik}/edit', [TopikController::class, 'edit'])->name('topik.edit');
        Route::put('/topik/{topik}', [TopikController::class, 'update'])->name('topik.update');
        Route::delete('/topik/{topik}', [TopikController::class, 'destroy'])->name('topik.destroy');

        // Modul Dosen (Fathan)
        Route::get('/dosen/create', [DosenController::class, 'create'])->name('dosen.create');
        Route::post('/dosen', [DosenController::class, 'store'])->name('dosen.store');
        Route::get('/dosen/{dosen}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
        Route::put('/dosen/{dosen}', [DosenController::class, 'update'])->name('dosen.update');
        Route::delete('/dosen/{dosen}', [DosenController::class, 'destroy'])->name('dosen.destroy');

        // Modul Mahasiswa / Tema (Diva) - Create, Edit, Delete
        Route::get('/mahasiswa/create', [TemaController::class, 'create'])->name('mahasiswa.create');
        Route::post('/mahasiswa', [TemaController::class, 'store'])->name('mahasiswa.store');
        Route::get('/mahasiswa/{mahasiswa}/edit', [TemaController::class, 'edit'])->name('mahasiswa.edit');
        Route::put('/mahasiswa/{mahasiswa}', [TemaController::class, 'update'])->name('mahasiswa.update');
        Route::delete('/mahasiswa/{mahasiswa}', [TemaController::class, 'destroy'])->name('mahasiswa.destroy');
    });

    // Bisa diakses ADMIN maupun USER (Lihat & Cari data)
    Route::get('/topik', [TopikController::class, 'index'])->name('topik.index');
    Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
    Route::get('/dosen/{dosen}', [DosenController::class, 'show'])->name('dosen.show');
    Route::get('/mahasiswa', [TemaController::class, 'index'])->name('mahasiswa.index');
});