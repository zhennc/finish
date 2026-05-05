<?php

use App\Http\Controllers\KadesController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->middleware(AuthMiddleware::class);

Route::resource('kades', KadesController::class)->middleware(AuthMiddleware::class);

Route::get('login', [KadesController::class, 'login']);
Route::post('login', [KadesController::class, 'loginr']);

Route::get('regis', [KadesController::class, 'regis']);
Route::post('regis', [KadesController::class, 'regisr']);

Route::get('/logout', function () {
    Auth::logout();
    return redirect('login');
});
