<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SertifikatController;

Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');


Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
Route::put('/guru/{guru}', [GuruController::class, 'update'])->name('guru.update');
Route::delete('/guru/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy');

Route::get('/sertifikasi', [SertifikatController::class, 'index'])->name('sertifikasi');
Route::post('/sertifikasi', [SertifikatController::class, 'store'])->name('sertifikasi.store');
Route::get('/sertifikasi/{id}/cetak', [SertifikatController::class, 'cetak'])->name('sertifikasi.cetak');

Route::get('/sertifikasi/{id}/detail', [SertifikatController::class, 'detail'])->name('sertifikasi.detail');

Route::delete('/sertifikasi/{id}', [SertifikatController::class, 'destroy'])->name('sertifikasi.destroy');

