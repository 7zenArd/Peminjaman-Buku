<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return view('auth.login');
});

Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::middleware(['role:admin'])->group(function () {

    Route::get('/buku', [BukuController::class, 'index']);
    Route::get('/buku/create', [BukuController::class, 'create']);
    Route::post('/buku/store', [BukuController::class, 'store']);
    Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
    Route::post('/buku/update/{id}', [BukuController::class, 'update']);
    Route::get('/buku/delete/{id}', [BukuController::class, 'destroy']);

    Route::get('/transaksi', [PeminjamanController::class, 'transaksi']);

    Route::get('/anggota', [AnggotaController::class, 'index']);
    Route::get('/anggota/create', [AnggotaController::class, 'create']);
    Route::post('/anggota/store', [AnggotaController::class, 'store']);
    Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit']);
    Route::post('/anggota/update/{id}', [AnggotaController::class, 'update']);
    Route::get('/anggota/delete/{id}', [AnggotaController::class, 'destroy']);

});

Route::middleware(['role:user'])->group(function () {

    Route::get('/pinjam', [PeminjamanController::class, 'index']);
    Route::post('/pinjam', [PeminjamanController::class, 'store']);
    Route::post('/kembali/{id}', [PeminjamanController::class, 'kembali']);

});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/user/dashboard', function () {
    return view('user.dashboard');
});
