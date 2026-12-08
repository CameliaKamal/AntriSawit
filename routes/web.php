<?php

<<<<<<< HEAD
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntreanController;

// Halaman Utama (Home / Index)
Route::get('/', function () {
    return view('home');
});

// Halaman Khusus CRUD Antrean
Route::resource('antrean', AntreanController::class);
=======
use App\Http\Controllers\PengirimanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/pengiriman');
});

Route::get('/dashboard', function () {
    return view('home');
})->name('dashboard');

Route::get('/pengiriman', [PengirimanController::class, 'create'])->name('pengiriman.create');
Route::post('/pengiriman', [PengirimanController::class, 'store'])->name('pengiriman.store');
>>>>>>> 3463fd6 (Instalasi project, penerapan template logistik, dan CRUD antrean sawit)
