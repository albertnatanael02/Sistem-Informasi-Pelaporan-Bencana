<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;


// Homepage publik.
Route::get('/', [HomeController::class, 'index'])
    ->name('homepage');