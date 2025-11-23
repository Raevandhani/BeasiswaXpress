<?php

use App\Http\Controllers\ApplyController;
use App\Http\Controllers\BeasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::resource('beasiswa', BeasiswaController::class);

Route::get('/apply/results', [ApplyController::class, 'index'])->name('apply.index');
Route::resource('apply', ApplyController::class)->except(['index']);