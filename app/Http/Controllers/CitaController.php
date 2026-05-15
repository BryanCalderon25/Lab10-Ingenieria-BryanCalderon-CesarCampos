<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\CitaDental;
use App\Patrones\Observer\SujetoCitaDental;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function __construct(
        private readonly SujetoCitaDental $sujetoCita
    ) {}

    public function registrarCita(Request $request): JsonResponse
    {
        // 1. Validar y Guardar en BD (Simulado o real)
        $cita = CitaDental::create([
            'paciente_id' => $request->input('paciente_id'),
            'odontologo_id' => $request->input('odontologo_id'),
            'fecha_hora' => now()->addDays(2),
            'motivo' => $request->input('motivo'),
            'estado' => 'programada',
        ]);

        // 2. Notificar a todos los interesados mediante el patrón Observer
        // El controlador NO sabe qué acciones se ejecutan (Email, Webhook, etc.)
        // Solo notifica al sujeto.
        $this->sujetoCita->notificar($cita);

        return response()->json([
            'mensaje' => 'Cita registrada y notificaciones enviadas.',
            'cita_id' => $cita->id
        ]);
    }
}
