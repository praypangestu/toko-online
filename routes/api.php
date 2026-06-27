<?php

use App\Http\Controllers\API\LocationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini kamu bisa mendaftarkan route API untuk aplikasi kamu.
| Semua route di file ini otomatis memiliki prefix "/api".
|
*/

// contoh route bawaan
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// route cek email register
Route::get('/register/check', [RegisterController::class, 'check'])->name('api-register-check');

Route::get('provinces', [LocationController::class, 'provinces'])->name('api-provinces');
Route::get('regencies/{provinces_id}', [LocationController::class, 'regencies'])->name('api-regencies');

