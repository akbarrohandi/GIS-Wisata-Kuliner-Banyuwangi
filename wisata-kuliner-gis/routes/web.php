<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KulinerController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\UserWisataController;
use App\Http\Controllers\UserKulinerController;
use App\Http\Controllers\UserPetaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ======================= AUTH =======================
Route::get('/login', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout')->middleware('auth');

// ======================= DASHBOARD =======================
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');
Route::get('/', [DashboardController::class, 'index'])->middleware('auth');

// ======================= ADMIN WISATA =======================
Route::middleware('auth')->prefix('wisata')->name('wisata.')->group(function () {
    Route::get('/', [WisataController::class, 'index'])->name('index');
    Route::get('/create', [WisataController::class, 'create'])->name('create');
    Route::post('/', [WisataController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [WisataController::class, 'edit'])->name('edit');
    Route::put('/{id}', [WisataController::class, 'update'])->name('update');
    Route::delete('/{id}', [WisataController::class, 'destroy'])->name('destroy');
    Route::get('/{id}', [WisataController::class, 'show'])->name('show'); // hanya admin
});

// ======================= ADMIN KULINER =======================
Route::middleware('auth')->prefix('kuliner')->name('kuliner.')->group(function () {
    Route::get('/', [KulinerController::class, 'index'])->name('index');
    Route::get('/create', [KulinerController::class, 'create'])->name('create');
    Route::post('/', [KulinerController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [KulinerController::class, 'edit'])->name('edit');
    Route::put('/{id}', [KulinerController::class, 'update'])->name('update');
    Route::delete('/{id}', [KulinerController::class, 'destroy'])->name('destroy');
    Route::get('/{id}', [KulinerController::class, 'show'])->name('show'); // hanya admin
});

// ======================= USER ROUTES =======================
Route::prefix('user')->name('user.')->group(function () {
    // Home User
    Route::get('/home', fn() => view('user.home'))->name('home');

    // Wisata
    Route::get('/wisata', [UserWisataController::class, 'index'])->name('wisata.index');
    Route::get('/wisata/{slug}', [UserWisataController::class, 'showBySlug'])->name('wisata.show');
    Route::post('/wisata/{id}/rating', [UserWisataController::class, 'rating'])->name('wisata.rating');
    Route::post('/wisata/{id}/review', [UserWisataController::class, 'submitReview'])->name('wisata.review');

    // Kuliner
    Route::get('/kuliner', [UserKulinerController::class, 'index'])->name('kuliner.index');
    Route::get('/kuliner/{slug}', [UserKulinerController::class, 'showBySlug'])->name('kuliner.show');
    Route::post('/kuliner/{id}/rating', [UserKulinerController::class, 'rating'])->name('kuliner.rating');
    Route::post('/kuliner/{id}/review', [UserKulinerController::class, 'submitReview'])->name('kuliner.review');
});

// ======================= PETA INTERAKTIF =======================
Route::get('/peta', [UserPetaController::class, 'index'])->name('user.peta');

// ======================= OPSIONAL (jika dipakai) =======================
Route::get('/data-wisata', [UserWisataController::class, 'index'])->name('user.wisata');
Route::get('/data-kuliner', [UserKulinerController::class, 'index'])->name('user.kuliner');
