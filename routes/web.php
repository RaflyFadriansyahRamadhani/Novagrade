<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KelasMapelController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SiswaPublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Jalur publik: siswa mengecek nilainya sendiri lewat NIS
|--------------------------------------------------------------------------
*/
Route::get('/', [SiswaPublicController::class, 'index'])->name('siswa.public.index');
Route::post('/proses-cari', [SiswaPublicController::class, 'cari'])->name('siswa.public.cari');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

/*
|--------------------------------------------------------------------------
| Dashboard admin & guru (wajib login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Validasi nilai oleh guru/admin
    Route::post('nilai/{id}/validasi', [NilaiController::class, 'validasi'])->name('nilai.validasi');

    // Data master
    Route::resource('kelas', KelasController::class)->except('show');
    Route::resource('guru', GuruController::class)->except('show');
    Route::resource('siswa', SiswaController::class)->except('show');
    Route::resource('mapel', MataPelajaranController::class)->except('show');

    // Ploting kurikulum & nilai (tanpa halaman edit/show)
    Route::resource('kelas-mapel', KelasMapelController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('nilai', NilaiController::class)->only(['index', 'create', 'store', 'destroy']);
});
