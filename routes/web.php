<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopikController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('topik', TopikController::class);