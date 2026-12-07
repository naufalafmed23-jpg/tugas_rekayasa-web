<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\GaleriController;

// 4 Menu Frontend
Route::get('/', [FrontController::class, 'home'])->name('front.home');
Route::get('/produk', [FrontController::class, 'produk'])->name('front.produk');
Route::get('/artikel', [FrontController::class, 'artikel'])->name('front.artikel');
Route::get('/galeri', [FrontController::class, 'galeri'])->name('front.galeri');

// Login & Logout Manual
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin (Middleware)
Route::middleware(['admin.auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/produks/export-pdf', [ProdukController::class, 'exportPdf'])->name('produks.pdf');

    Route::resource('produks', ProdukController::class);
    Route::resource('artikels', ArtikelController::class);
    Route::resource('profils', ProfilController::class);
    Route::resource('galeris', GaleriController::class);
});