<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KelasSiswaController;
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




// Kelas
Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
Route::get('/kelas/{kelas}', [KelasController::class, 'show'])->name('kelas.show');
Route::put('/kelas/{kelas}', [KelasController::class, 'update'])->name('kelas.update');
Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy');

// Anggota kelas
Route::post('/kelas/{kelas}/siswa', [KelasSiswaController::class, 'store'])->name('kelas.siswa.store');
Route::put('/kelas/{kelas}/siswa/{siswa}', [KelasSiswaController::class, 'update'])->name('kelas.siswa.update');
Route::delete('/kelas/{kelas}/siswa/{siswa}', [KelasSiswaController::class, 'destroy'])->name('kelas.siswa.destroy');

// Jadwal
Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->name('jadwal.update');
Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');
Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
Route::put('/guru/{guru}', [GuruController::class, 'update'])->name('guru.update');
Route::delete('/guru/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy');

Route::get('/sertifikasi', [SertifikatController::class, 'index'])->name('sertifikasi');
Route::post('/sertifikasi', [SertifikatController::class, 'store'])->name('sertifikasi.store');
Route::get('/sertifikasi/{id}/cetak', [SertifikatController::class, 'cetak'])->name('sertifikasi.cetak');

Route::get('/sertifikasi/{id}/detail', [SertifikatController::class, 'detail'])->name('sertifikasi.detail');

Route::delete('/sertifikasi/{id}', [SertifikatController::class, 'destroy'])->name('sertifikasi.destroy');

