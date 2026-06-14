<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TblNamaController;
use App\Http\Controllers\TblTransaksiController;
use App\Http\Controllers\TblTreeController;

// Fitur 1
Route::get('/user/nama', [TblNamaController::class, 'index']);
Route::get('/user/grouping-nama', [TblNamaController::class, 'groupingNama']);

// Fitur 2
Route::get('/user/transaksi', [TblTransaksiController::class, 'index']);
Route::post('/user/transaksi', [TblTransaksiController::class, 'store']);

// Fitur 3
Route::get('/user/tree', [TblTreeController::class, 'index']);
Route::get('/user/tree/search', [TblTreeController::class, 'searchFullPath']);
Route::post('/user/tree/store', [TblTreeController::class, 'store']);
Route::get('/user/tree/all', [TblTreeController::class, 'getAll']);
