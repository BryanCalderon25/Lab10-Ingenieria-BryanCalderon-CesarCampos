<?php

declare(strict_types=1);

namespace App\Patrones\Observer\Observadores;

use App\Models\CitaDental;
use App\Patrones\Observer\IObservadorCitaDental;
use Illuminate\Support\Facades\Log;

class GeneradorExpedienteClinico implements IObservadorCitaDental
{
    public function alRegistrarCita(CitaDental $cita): void
    {
        Log::info("EXPEDIENTE CLÍNICO: Creando entrada automática en el historial del paciente ID #{$cita->paciente_id}.");
    }
}
