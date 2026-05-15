<?php

declare(strict_types=1);

namespace App\Patrones\Observer\Observadores;

use App\Models\CitaDental;
use App\Patrones\Observer\IObservadorCitaDental;
use Illuminate\Support\Facades\Log;

class WebhookMinisterioSalud implements IObservadorCitaDental
{
    public function alRegistrarCita(CitaDental $cita): void
    {
        Log::info("MINISTERIO DE SALUD: Enviando notificación de salud pública vía Webhook (Sincronización Nacional).");
    }
}
