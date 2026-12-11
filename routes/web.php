<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KelasSiswaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NilaiAbsensiController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\DetailPembayaranController;
use Illuminate\Support\Facades\Route;

// LOGIN & LOGOUT
Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

// MANAJEMEN SISWA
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

// Kelas
// MANAJEMEN KELAS
Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
Route::get('/kelas/{kelas}', [KelasController::class, 'show'])->name('kelas.show');
Route::put('/kelas/{kelas}', [KelasController::class, 'update'])->name('kelas.update');
Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy');

// ANGGOTA KELAS
Route::post('/kelas/{kelas}/siswa', [KelasSiswaController::class, 'store'])->name('kelas.siswa.store');
Route::put('/kelas/{kelas}/siswa/{siswa}', [KelasSiswaController::class, 'update'])->name('kelas.siswa.update');
Route::delete('/kelas/{kelas}/siswa/{siswa}', [KelasSiswaController::class, 'destroy'])->name('kelas.siswa.destroy');

// MANAJEMEN JADWAL
Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->name('jadwal.update');
Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

// MANAJEMEN GURU
Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
Route::put('/guru/{guru}', [GuruController::class, 'update'])->name('guru.update');
Route::delete('/guru/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy');

// MANAJEMEN SERTIFIKAT
Route::get('/sertifikasi', [SertifikatController::class, 'index'])->name('sertifikasi');
Route::post('/sertifikasi', [SertifikatController::class, 'store'])->name('sertifikasi.store');
Route::get('/sertifikasi/{id}/cetak', [SertifikatController::class, 'cetak'])->name('sertifikasi.cetak');
Route::get('/sertifikasi/{id}/detail', [SertifikatController::class, 'detail'])->name('sertifikasi.detail');
Route::delete('/sertifikasi/{id}', [SertifikatController::class, 'destroy'])->name('sertifikasi.destroy');

// MANAJEMEN PEMBAYARAN
Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
Route::put('/pembayaran/{id}', [PembayaranController::class, 'update'])->name('pembayaran.update');
Route::delete('/pembayaran/{id}', [PembayaranController::class, 'delete'])->name('pembayaran.delete');

// DETAIL PEMBAYARAN
Route::get('/detail-pembayaran', function () {
    return redirect()->route('pembayaran.index');});
Route::post('/detail-pembayaran', [DetailPembayaranController::class, 'store'])->name('detail-pembayaran.store');

// RIWAYAT PEMBAYARAN
Route::get('/pembayaran/riwayat/{siswa_id}', [PembayaranController::class, 'riwayat'])->name('pembayaran.riwayat');
