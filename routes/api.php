<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('/kades', ApiController::class)->middleware('auth:sanctum');

Route::post('/login', [ApiAuthController::class, 'login']);
Route::post('/regis', [ApiAuthController::class, 'regis']);
Route::post('/logout', [ApiAuthController::class, 'logout']);
