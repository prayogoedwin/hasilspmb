<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SpmbController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/spmb', [SpmbController::class, 'index']);
Route::get('/spmb/by-judul', [SpmbController::class, 'byJudul']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [UserController::class, 'me']);
    Route::get('/users', [UserController::class, 'index'])->middleware('role:admin');
});
