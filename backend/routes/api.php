<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MetricsController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['status' => 'ok', 'message' => 'User Management API']);
});
Route::get('/health', [HealthController::class, 'check']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/messages', [MessageController::class, 'index']);
Route::get('/metrics', [MetricsController::class, 'metrics']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::middleware('admin')->group(function () {
        Route::apiResource('users', UserController::class);
        Route::post('/messages', [MessageController::class, 'store']);
        Route::delete('/messages/{message}', [MessageController::class, 'destroy']);
    });
});