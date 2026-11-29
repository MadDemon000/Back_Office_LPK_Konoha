<?php

use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/',[LoginController::class, 'login'])->name('login');
Route::get('/siswa',[SiswaController::class, 'siswa'])->name('siswa');
Route::get('/karyawan',[KaryawanController::class, 'karyawan'])->name('karyawan');


