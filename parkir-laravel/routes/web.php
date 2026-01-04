<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkirController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/parkir', [ParkirController::class, 'index']);
    Route::post('/parkir/masuk', [ParkirController::class, 'masuk']);
    Route::get('/parkir/keluar/{id}', [ParkirController::class, 'keluar']);
    Route::get('/parkir/riwayat', [ParkirController::class, 'riwayat']);
    Route::get('/parkir/laporan', [ParkirController::class, 'laporan']);
    Route::get('/parkir/laporan/cetak', [ParkirController::class, 'cetakLaporan']);
    Route::get('/parkir/struk/{id}', [ParkirController::class, 'cetakStruk']);
});



