<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KelasSiswaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\AbsensiController;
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
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
});

// AKADEMIK
Route::middleware(['auth', 'checkrole:Akademik,Kepala Akademik'])->group(function () {

    // MANAJEMEN SISWA
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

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

    // MANAJEMEN SERTIFIKASI
    Route::get('/sertifikasi', [SertifikatController::class, 'index'])->name('sertifikasi');
    Route::post('/sertifikasi', [SertifikatController::class, 'store'])->name('sertifikasi.store');
    Route::get('/sertifikasi/{id}/cetak', [SertifikatController::class, 'cetak'])->name('sertifikasi.cetak');
    Route::get('/sertifikasi/{id}/detail', [SertifikatController::class, 'detail'])->name('sertifikasi.detail');
    Route::delete('/sertifikasi/{id}', [SertifikatController::class, 'destroy'])->name('sertifikasi.destroy');

});

// ADMIN
Route::middleware(['auth', 'checkrole:Administrasi'])->group(function () {

    // MANAJEMEN PEMBAYARAN
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::put('/pembayaran/{id}', [PembayaranController::class, 'update'])->name('pembayaran.update');
    Route::delete('/pembayaran/{id}', [PembayaranController::class, 'delete'])->name('pembayaran.delete');

    // DETAIL PEMBAYARAN
    Route::get('/detail-pembayaran', function () {
        return redirect()->route('pembayaran.index');
    });

    Route::post('/detail-pembayaran', [DetailPembayaranController::class, 'store'])->name('detail-pembayaran.store');

    // RIWAYAT PEMBAYARAN
    Route::get('/pembayaran/riwayat/{siswa_id}', [PembayaranController::class, 'riwayat'])->name('pembayaran.riwayat');

    // BUKTI PEMBAYARAN
    Route::get('/pembayaran/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');

});

// GURU
Route::middleware(['auth', 'checkrole:Guru,Akademik,Kepala Akademik'])->group(function () {

    // NILAI SISWA
    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
    Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');
    Route::put('/nilai/{nilai}', [NilaiController::class, 'update'])->name('nilai.update');
    Route::delete('/nilai/{nilai}', [NilaiController::class, 'destroy'])->name('nilai.destroy');

    // ABSENSI SISWA
    Route::get('/absensi', function () {
        return redirect()->route('nilai.index');
    })->name('absensi.index');

    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::put('/absensi/{absensi}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('/absensi/{absensi}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');

});
