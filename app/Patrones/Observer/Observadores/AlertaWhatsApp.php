<?php

declare(strict_types=1);

namespace App\Patrones\Observer\Observadores;

use App\Models\CitaDental;
use App\Patrones\Observer\IObservadorCitaDental;
use Illuminate\Support\Facades\Log;

class AlertaWhatsApp implements IObservadorCitaDental
{
    public function alRegistrarCita(CitaDental $cita): void
    {
        Log::info("WHATSAPP: Enviando recordatorio instantáneo al celular del paciente.");
    }
}
