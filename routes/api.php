<?php

use App\Http\Controllers\Api\AlbumController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FotoController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::get('fotos', [FotoController::class, 'index']);
Route::get('fotos/{foto}', [FotoController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('albums', [AlbumController::class, 'index']);
    Route::post('albums', [AlbumController::class, 'store']);
    Route::get('albums/{album}', [AlbumController::class, 'show']);

    Route::post('fotos', [FotoController::class, 'store']);
    Route::post('fotos/{foto}/komentar', [FotoController::class, 'komentar']);
    Route::post('fotos/{foto}/like', [FotoController::class, 'toggleLike']);
});
