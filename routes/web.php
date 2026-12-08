<?php

use App\Http\Controllers\BahanController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'login'])->name('login');
Route::post('/masuk', [PageController::class, 'masuk'])->name('masuk');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [PageController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [PageController::class, 'profile'])->name('profile');

    // Read-only untuk semua user yang login (admin & user/staf)
    Route::get('/pengelolaan', [BahanController::class, 'index'])->name('pengelolaan');
    Route::get('/kategori', [CategoryController::class, 'index'])->name('kategori.index');

    // Create, Update, Delete hanya untuk role admin
    Route::middleware('role:admin')->group(function () {
        Route::post('/pengelolaan', [BahanController::class, 'store'])->name('bahan.store');
        Route::put('/pengelolaan/{bahan}', [BahanController::class, 'update'])->name('bahan.update');
        Route::delete('/pengelolaan/{bahan}', [BahanController::class, 'destroy'])->name('bahan.destroy');

        Route::post('/kategori', [CategoryController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('kategori.destroy');
    });
});
