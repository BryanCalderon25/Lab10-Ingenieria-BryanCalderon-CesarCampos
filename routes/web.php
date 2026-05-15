<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index']);
Route::post('/pacientes', [DashboardController::class, 'guardarPaciente']);
Route::post('/citas', [DashboardController::class, 'guardarCita']);
Route::post('/tratamientos/generar', [DashboardController::class, 'generarTratamiento']);
