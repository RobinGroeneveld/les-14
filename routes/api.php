<?php

use App\Http\Controllers\ApiAuthController;
use Illuminate\Http\Request;
use App\Http\Controllers\InstrumentController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/instruments', [InstrumentController::class, 'index']);

Route::get('/instruments/{id}', [InstrumentController::class, 'show'])->middleware('auth:sanctum');

Route::post('/instruments', [InstrumentController::class, 'store'])->middleware('auth:sanctum');

Route::get('/instruments/{id}/edit', [InstrumentController::class, 'edit']);

Route::put('/instruments/{id}', [InstrumentController::class, 'update'])->middleware('auth:sanctum');

Route::delete('/instruments/{id}', [InstrumentController::class, 'destroy'])->middleware('auth:sanctum');

Route::post('/login', [ApiAuthController::class, 'login']);



