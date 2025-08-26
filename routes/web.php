<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DTransaksiController;
use App\Http\Controllers\PerbandinganVarietasController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MasterVarietasController;
use App\Http\Controllers\MasterKomoditasController;
use App\Http\Controllers\MasterKarakteristikController;
use App\Http\Controllers\MasterEkspresiController;

//LOGIN
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])
         ->middleware('throttle:10,1') // 10 attempt per menit
         ->name('login.perform');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Contoh halaman setelah login (ganti dengan dashboard UBIS kamu)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');


// Form Input Transaksi
Route::get('/input-transaksi', [DTransaksiController::class, 'formStep1'])->name('input_transaksi.step1');
Route::post('/input-transaksi', [DTransaksiController::class, 'formStep2'])->name('input_transaksi.step2');
Route::post('/input-transaksi/save', [DTransaksiController::class, 'storeGrid'])->name('input_transaksi.save');

// Dashboard Perbandingan (Halaman utama)
Route::get('/perbandingan-varietas', [PerbandinganVarietasController::class, 'index'])->name('perbandingan.index');

// Saran Varietas Pembanding (AJAX)
Route::post('/perbandingan-varietas/saran', [PerbandinganVarietasController::class, 'saranPembanding'])->name('perbandingan.saran');

// Tabel Perbandingan (AJAX)
Route::post('/perbandingan-varietas/tabel', [PerbandinganVarietasController::class, 'tabelPerbandingan'])->name('perbandingan.tabel');

// List Varietas by Komoditas (AJAX dropdown, select2 dsb)
Route::get('/get-varietas', [PerbandinganVarietasController::class, 'getVarietasByKomoditas'])->name('getVarietas.byKomoditas');

// Halaman Welcome (home)
Route::get('/', function() {
    return redirect('/perbandingan-varietas');
});

Route::prefix('master/varietas')->name('master.varietas.')->group(function () {
    Route::get('/',                [MasterVarietasController::class, 'index'])->name('index'); // list
    Route::get('/{id}/edit',       [MasterVarietasController::class, 'edit'])->name('edit');   // form edit (grid)
    Route::put('/{id}',            [MasterVarietasController::class, 'update'])->name('update'); // simpan edit
});

Route::prefix('master/komoditas')->name('master.komoditas.')->group(function () {
    Route::get('/',          [MasterKomoditasController::class, 'index'])->name('index');   // list
    Route::get('/create',    [MasterKomoditasController::class, 'create'])->name('create'); // form tambah
    Route::post('/',         [MasterKomoditasController::class, 'store'])->name('store');   // simpan baru
    Route::get('/{id}/edit', [MasterKomoditasController::class, 'edit'])->name('edit');     // form edit
    Route::put('/{id}',      [MasterKomoditasController::class, 'update'])->name('update'); // simpan edit
});

Route::prefix('master/karakteristik')->name('master.karakteristik.')->group(function () {
    Route::get('/',            [MasterKarakteristikController::class, 'index'])->name('index');
    Route::get('/create',      [MasterKarakteristikController::class, 'create'])->name('create');
    Route::post('/',           [MasterKarakteristikController::class, 'store'])->name('store');
    Route::get('/{id}/edit',   [MasterKarakteristikController::class, 'edit'])->name('edit');
    Route::put('/{id}',        [MasterKarakteristikController::class, 'update'])->name('update');
});

Route::prefix('master/ekspresi')->name('master.ekspresi.')->group(function () {
    Route::get('/',            [MasterEkspresiController::class, 'index'])->name('index');   // list + filter
    Route::get('/create',      [MasterEkspresiController::class, 'create'])->name('create'); // form tambah
    Route::post('/',           [MasterEkspresiController::class, 'store'])->name('store');   // simpan baru
    Route::get('/{id}/edit',   [MasterEkspresiController::class, 'edit'])->name('edit');     // form edit
    Route::put('/{id}',        [MasterEkspresiController::class, 'update'])->name('update'); // simpan edit
    Route::resource('master/komoditas', MasterKomoditasController::class);
});