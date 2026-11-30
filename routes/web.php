<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [HomeController::class, 'index']);

Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('/question/store', [QuestionController::class, 'response'])
    ->name('question.response');

Route::get('dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// Tambahkan baris route CV ini di atas Route::resource
Route::get('pelanggan/{id}/cv', [PelangganController::class, 'showCv'])
    ->name('pelanggan.cv');

Route::resource('pelanggan', PelangganController::class);

Route::resource('user', UserController::class);

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Wajib Login (checkislogin)
Route::group(['middleware' => ['checkislogin']], function () {

    // Halaman yang bisa diakses semua user yang sudah login (misalnya dashboard)
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus Super Admin: bisa akses semua fitur user & pelanggan
    Route::group(['middleware' => ['checkrole:Super Admin']], function () {
        Route::resource('user', UserController::class);
        Route::resource('pelanggan', PelangganController::class);
    });

    // Khusus Super Admin & Mitra: hanya bisa akses halaman edit & update
    Route::group(['middleware' => ['checkrole:Super Admin,Mitra']], function () {
        Route::resource('pelanggan', PelangganController::class)->only(['edit', 'update']);
        Route::resource('user', UserController::class)->only(['edit', 'update']);
    });

});
