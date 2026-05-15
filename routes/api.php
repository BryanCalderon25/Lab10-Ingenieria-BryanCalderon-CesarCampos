<?php

use App\Http\Controllers\CitaController;
use App\Http\Controllers\TratamientoController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web & API Routes - DentalCare CR
|--------------------------------------------------------------------------
*/

// Dashboard Principal (Vista Blade)
Route::get('/', [DashboardController::class, 'index']);

Route::prefix('dental')->group(function () {
    
    // Probar Patrón Factory Method
    Route::post('/tratamientos/crear', [TratamientoController::class, 'crearTratamiento']);

    // Probar Patrón Observer
    Route::post('/citas/registrar', [CitaController::class, 'registrarCita']);

    // Simulación para Dashboard
    Route::get('/simular-cita', [DashboardController::class, 'simularCita']);
});
