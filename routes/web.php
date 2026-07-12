<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\DashboardController;

// Authorized Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::view('/', 'app')->name('app');
    Route::post('/login', [SessionsController::class, 'store']);
});
