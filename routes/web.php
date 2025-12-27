<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('login')->group(function () {

     Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/logout', [AuthController::class, 'logout']);

    Route::middleware('user')->group(function () {
        Route::get('/daftar-kegiatan', [PendaftaranController::class, 'index']);
        Route::post('/daftar/{id}', [PendaftaranController::class, 'store']);
    });

    Route::middleware('admin')->group(function () {
        Route::resource('kegiatan', KegiatanController::class);
        Route::resource('user', UserController::class);
        Route::get('/laporan', [LaporanController::class, 'index']);
    });
});
