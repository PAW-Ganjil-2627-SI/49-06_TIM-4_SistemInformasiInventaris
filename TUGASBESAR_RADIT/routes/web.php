<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RakController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Rute Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Hak akses Lihat, Tambah, Ubah untuk Admin & Staff (kecuali destroy)
    Route::resource('rak', RakController::class)->except(['destroy']);

    // Hak akses Hapus KHUSUS ADMIN
    Route::delete('/rak/{rak}', [RakController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('rak.destroy');
});

require __DIR__.'/auth.php';
