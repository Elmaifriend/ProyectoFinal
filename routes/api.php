<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SensorController;
use App\Http\Controllers\DashboardController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



// Ruta para que la Raspberry suba datos
Route::post('/readings', [SensorController::class, 'store']);

// Ruta para que la Raspberry pregunte por comandos
Route::get('/get-command', [SensorController::class, 'getCommand']);

// Ruta para el botón "Activar Alarma" del frontend
Route::post('/manual-alarm', [SensorController::class, 'triggerManualAlarm']);

// Ruta para que el Frontend actualice las gráficas
Route::get('/dashboard-stats', [DashboardController::class, 'stats']);