<?php

use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\LoginController;
// use App\Http\Controllers\PasswordController;
use App\Http\Controllers\DTransaksiController;
use App\Http\Controllers\PerbandinganVarietasController;
use App\Http\Controllers\MasterVarietasController;
use App\Http\Controllers\MasterKomoditasController;
use App\Http\Controllers\MasterKarakteristikController;
use App\Http\Controllers\MasterEkspresiController;
use App\Http\Controllers\PvtController;
use App\Http\Controllers\PageController;

// // ========== GUEST ==========
// Route::middleware('guest')->group(function () {
//     Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
//     Route::post('/login', [LoginController::class, 'login'])
//         ->middleware('throttle:5,1') // batasi 5x/menit
//         ->name('login.attempt');
// });

// // ========== AUTH ==========
// Route::middleware('auth')->group(function () {
//     // Logout & ganti password
//     Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
//     Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
//     Route::post('/password', [PasswordController::class, 'update'])->name('password.update');

//     // Home → Perbandingan (dashboard)
//     Route::redirect('/', '/perbandingan-varietas')->name('dashboard');

    // Input Transaksi
    Route::get('/input-transaksi', [DTransaksiController::class, 'formStep1'])->name('input_transaksi.step1');
    Route::post('/input-transaksi', [DTransaksiController::class, 'formStep2'])->name('input_transaksi.step2');
    Route::post('/input-transaksi/save', [DTransaksiController::class, 'storeGrid'])->name('input_transaksi.save');

    // Perbandingan Varietas
    Route::get('/perbandingan-varietas', [PerbandinganVarietasController::class, 'index'])->name('perbandingan.index');
    Route::post('/perbandingan-varietas/saran', [PerbandinganVarietasController::class, 'saranPembanding'])->name('perbandingan.saran');
    Route::post('/perbandingan-varietas/tabel', [PerbandinganVarietasController::class, 'tabelPerbandingan'])->name('perbandingan.tabel');
    Route::get('/get-varietas', [PerbandinganVarietasController::class, 'getVarietasByKomoditas'])->name('getVarietas.byKomoditas');

    // Master Varietas
    Route::prefix('master/varietas')->name('master.varietas.')->group(function () {
        Route::get('/',          [MasterVarietasController::class, 'index'])->name('index');
        Route::get('/{id}/edit', [MasterVarietasController::class, 'edit'])->name('edit');
        Route::put('/{id}',      [MasterVarietasController::class, 'update'])->name('update');
    });

    // Master Komoditas
    Route::prefix('master/komoditas')->name('master.komoditas.')->group(function () {
        Route::get('/',          [MasterKomoditasController::class, 'index'])->name('index');
        Route::get('/create',    [MasterKomoditasController::class, 'create'])->name('create');
        Route::post('/',         [MasterKomoditasController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [MasterKomoditasController::class, 'edit'])->name('edit');
        Route::put('/{id}',      [MasterKomoditasController::class, 'update'])->name('update');
    });

    // Master Karakteristik
    Route::prefix('master/karakteristik')->name('master.karakteristik.')->group(function () {
        Route::get('/',          [MasterKarakteristikController::class, 'index'])->name('index');
        Route::get('/create',    [MasterKarakteristikController::class, 'create'])->name('create');
        Route::post('/',         [MasterKarakteristikController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [MasterKarakteristikController::class, 'edit'])->name('edit');
        Route::put('/{id}',      [MasterKarakteristikController::class, 'update'])->name('update');
    });

    // Master Ekspresi
    Route::prefix('master/ekspresi')->name('master.ekspresi.')->group(function () {
        Route::get('/',          [MasterEkspresiController::class, 'index'])->name('index');
        Route::get('/create',    [MasterEkspresiController::class, 'create'])->name('create');
        Route::post('/',         [MasterEkspresiController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [MasterEkspresiController::class, 'edit'])->name('edit');
        Route::put('/{id}',      [MasterEkspresiController::class, 'update'])->name('update');
    });

    Route::get('/pvt', [PvtController::class, 'index'])
    ->name('pvt.index');
// });

// Optional fallback (aktifkan bila perlu):
// Route::fallback(fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));


    Route::get('/', [PageController::class, 'home']);