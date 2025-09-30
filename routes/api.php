<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResiduoController;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/residuos', [ResiduoController::class, 'store']);
    Route::get('/residuos', [ResiduoController::class, 'index']);
});