<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/',[LoginController::class, 'login'])->name('login');
Route::get('/dashboard',[DashboardController::class, 'dashboard'])->name('dashboard');
Route::get('/siswa',[SiswaController::class, 'siswa'])->name('siswa');
Route::get('/guru',[GuruController::class, 'guru'])->name('guru');



