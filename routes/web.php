<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntreanController;
use App\Http\Controllers\AuthController;

// Halaman Utama (Home / Index)
Route::get('/', function () {
    return view('home');
});

// Halaman Khusus CRUD Antrean
Route::resource('antrean', AntreanController::class);

// Route Login & Logout
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');
