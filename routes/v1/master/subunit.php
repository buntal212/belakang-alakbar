<?php

use App\Http\Controllers\Api\Master\SubunitController;
use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => 'auth:sanctum',
    'prefix' => 'master/subunit',
], function () {
    Route::get('/getsubunit', [SubunitController::class, 'index']);
    Route::get('/getall', [SubunitController::class, 'all']);
    Route::post('/simpan', [SubunitController::class, 'store']);
    Route::post('/delete', [SubunitController::class, 'destroy']);
});
