<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NilaiAbsensiController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');



Route::get('/nilai-absen', [NilaiAbsensiController::class, 'index'])->name('nilai-absen.index');
Route::post('/nilai-absen', [NilaiAbsensiController::class, 'store'])->name('nilai-absen.store');
Route::put('/nilai-absen/update-nilai', [NilaiAbsensiController::class, 'updateNilai'])->name('nilai-absen.update-nilai');
Route::put('/nilai-absen/update-absen', [NilaiAbsensiController::class, 'updateAbsen'])->name('nilai-absen.update-absen');
Route::delete('/nilai-absen/{id}', [NilaiAbsensiController::class, 'destroy'])->name('nilai-absen.destroy');
Route::put('/nilai-absen/{id}', [NilaiAbsensiController::class, 'update'])->name('nilai-absen.update');