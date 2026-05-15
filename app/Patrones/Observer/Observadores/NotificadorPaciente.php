<?php

declare(strict_types=1);

namespace App\Patrones\Observer\Observadores;

use App\Models\CitaDental;
use App\Patrones\Observer\IObservadorCitaDental;
use Illuminate\Support\Facades\Log;

class NotificadorPaciente implements IObservadorCitaDental
{
    public function alRegistrarCita(CitaDental $cita): void
    {
        Log::info("ENVIANDO CORREO: Estimado paciente, su cita ha sido programada para el {$cita->fecha_hora->format('d/m/Y H:i')}.");
    }
}
