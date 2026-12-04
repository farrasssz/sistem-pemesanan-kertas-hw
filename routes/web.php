<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisKertasController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PesananPelangganController;
use Illuminate\Support\Facades\Route;

// Etalase katalog (bisa diakses tanpa login)
Route::get('/', [KatalogController::class, 'index'])->name('katalog');
Route::get('/katalog/{jenisKertas}', [KatalogController::class, 'show'])->name('katalog.show');

// Autentikasi
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::middleware('checkislogin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Area pelanggan
    Route::middleware('checkrole:pelanggan')->prefix('pesanan')->name('pelanggan.pesanan.')->group(function () {
        Route::get('/', [PesananPelangganController::class, 'index'])->name('index');
        Route::get('/baru/{jenisKertas}', [PesananPelangganController::class, 'create'])->name('create');
        Route::post('/', [PesananPelangganController::class, 'store'])->name('store');
        Route::get('/{pesanan}', [PesananPelangganController::class, 'show'])->name('show');
        Route::get('/{pesanan}/ubah', [PesananPelangganController::class, 'edit'])->name('edit');
        Route::put('/{pesanan}', [PesananPelangganController::class, 'update'])->name('update');
        Route::post('/{pesanan}/batal', [PesananPelangganController::class, 'batal'])->name('batal');
        Route::post('/{pesanan}/pesan-ulang', [PesananPelangganController::class, 'pesanUlang'])->name('pesan-ulang');
        Route::post('/{pesanan}/bukti-transfer', [PesananPelangganController::class, 'uploadBukti'])->name('upload-bukti');
    });

    // Area pengelola
    Route::middleware('checkrole:pengelola')->prefix('pengelola')->name('pengelola.')->group(function () {
        Route::resource('jenis-kertas', JenisKertasController::class)
            ->except(['show'])
            ->names('jenis-kertas')
            ->parameters(['jenis-kertas' => 'jenisKertas']);

        Route::get('pesanan', [PesananController::class, 'index'])->name('pesanan.index');
        Route::get('pesanan/input-whatsapp', [PesananController::class, 'createWhatsapp'])->name('pesanan.create-whatsapp');
        Route::post('pesanan/input-whatsapp', [PesananController::class, 'storeWhatsapp'])->name('pesanan.store-whatsapp');
        Route::post('pesanan/pelanggan-baru', [PesananController::class, 'quickStorePelanggan'])->name('pesanan.quick-store-pelanggan');
        Route::get('pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
        Route::get('pesanan/{pesanan}/cetak', [PesananController::class, 'cetak'])->name('pesanan.cetak');
        Route::patch('pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.status');
        Route::patch('pesanan/{pesanan}/nomor-urut', [PesananController::class, 'updateNomorUrut'])->name('pesanan.nomor-urut');
        Route::post('pesanan/{pesanan}/verifikasi-pembayaran', [PesananController::class, 'verifikasiPembayaran'])->name('pesanan.verifikasi-pembayaran');

        Route::get('pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
        Route::patch('pelanggan/{pelanggan}/teken', [PelangganController::class, 'toggleTeken'])->name('pelanggan.toggle-teken');
    });
});
