<?php

use App\Http\Controllers\Api\Penerimaanyayasan\TagihanSiswaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('penerimaan-yayasan/tagihan-siswa')->group(function () {
    Route::get('/', [TagihanSiswaController::class, 'index']);
    Route::get('/siswa', [TagihanSiswaController::class, 'siswa']);
    Route::get('/preview', [TagihanSiswaController::class, 'preview']);
    Route::post('/', [TagihanSiswaController::class, 'store']);
});
