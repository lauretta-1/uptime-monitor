<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MonitorController;
use App\Http\Controllers\Api\MonitorHistoryController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
	Route::post('logout', [AuthController::class, 'logout']);

	Route::get('monitors', [MonitorController::class, 'index']);
	Route::post('monitors', [MonitorController::class, 'store']);
	Route::get('monitors/{id}/history', [MonitorHistoryController::class, 'index']);
});
