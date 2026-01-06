<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\PelangganController;
use App\Http\Controllers\Api\KelasController;

// ==================
// LOGIN (TANPA TOKEN)
// ==================
Route::post('/login', [AuthController::class, 'login']);

// ==================
// ROUTE DENGAN TOKEN
// ==================
Route::middleware('auth:sanctum')->group(function () {

    // PRODUK
    Route::post('/produk/create', [ProdukController::class, 'create']);
    Route::get('/produk/read', [ProdukController::class, 'read']);
    Route::post('/produk/update', [ProdukController::class, 'update']);
    Route::post('/produk/delete', [ProdukController::class, 'delete']);

    // KATEGORI
    Route::post('/kategori/create', [KategoriController::class, 'create']);
    Route::get('/kategori/read', [KategoriController::class, 'read']);
    Route::post('/kategori/update', [KategoriController::class, 'update']);
    Route::post('/kategori/delete', [KategoriController::class, 'delete']);

    // PELANGGAN
    Route::post('/pelanggan/create', [PelangganController::class, 'create']);
    Route::get('/pelanggan/read', [PelangganController::class, 'read']);
    Route::post('/pelanggan/update', [PelangganController::class, 'update']);
    Route::post('/pelanggan/delete', [PelangganController::class, 'delete']);

    // KELAS ✅
    Route::post('/kelas/create', [KelasController::class, 'create']);
    Route::get('/kelas/read', [KelasController::class, 'read']);
    Route::post('/kelas/update', [KelasController::class, 'update']);
    Route::post('/kelas/delete', [KelasController::class, 'delete']);
});
