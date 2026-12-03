<?php

use Illuminate\Support\Facades\Route;

Route::prefix('petugas')->group(function() {
    Route::get('/dashboard', function () {
        return view('petugas.dashboard');
    })->name('petugas.dashboard');
});