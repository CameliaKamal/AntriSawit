<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntreanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

// ==========================================
// 1. HALAMAN UTAMA PUBLIK (HOME)
// ==========================================
Route::get('/', function () {
    return view('home');
})->name('home');

Route::resource('antrean', AntreanController::class);

// ==========================================
// 2. AUTENTIKASI (LOGIN, REGISTER, LOGOUT)
// ==========================================
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');

// ==========================================
// 3. PANEL KHUSUS ADMIN
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Kelola Akun User
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::delete('/users/{id}', [AdminController::class, 'usersDestroy'])->name('users.destroy');

    // Kelola Data Sopir
    Route::get('/sopir', [AdminController::class, 'sopirIndex'])->name('sopir.index');
    Route::post('/sopir', [AdminController::class, 'sopirStore'])->name('sopir.store');
    Route::put('/sopir/{id}', [AdminController::class, 'sopirUpdate'])->name('sopir.update');
    Route::delete('/sopir/{id}', [AdminController::class, 'sopirDestroy'])->name('sopir.destroy');

    // Kelola Antrean
    Route::get('/antrean', [AdminController::class, 'antreanIndex'])->name('antrean.index');
    Route::put('/antrean/{id}/assign-sopir', [AdminController::class, 'assignSopir'])->name('antrean.assignSopir');
    Route::put('/antrean/{id}/update-status', [AdminController::class, 'updateStatusAntrean'])->name('antrean.updateStatus');

    // Kelola Penimbangan
    Route::get('/penimbangan', [AdminController::class, 'penimbanganIndex'])->name('penimbangan.index');
    Route::post('/penimbangan/{id}', [AdminController::class, 'penimbanganStore'])->name('penimbangan.store');

    // Riwayat & Laporan Pengiriman
    Route::get('/riwayat', [AdminController::class, 'riwayatIndex'])->name('riwayat.index');
    Route::get('/laporan', [AdminController::class, 'laporanIndex'])->name('laporan.index');
});

// ==========================================
// 4. PANEL KHUSUS USER / PEMASOK
// ==========================================
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengiriman/daftar', [UserController::class, 'createPengiriman'])->name('pengiriman.create');
    Route::post('/pengiriman/daftar', [UserController::class, 'storePengiriman'])->name('pengiriman.store');
    Route::get('/riwayat', [UserController::class, 'riwayat'])->name('riwayat');
    Route::get('/profil', [UserController::class, 'profil'])->name('profil');
    Route::put('/profil', [UserController::class, 'updateProfil'])->name('profil.update');
});
