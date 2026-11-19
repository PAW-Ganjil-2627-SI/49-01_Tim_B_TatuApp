<?php

use App\Http\Controllers\TemaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

Route::resource('mahasiswa', TemaController::class)->except(['show']);