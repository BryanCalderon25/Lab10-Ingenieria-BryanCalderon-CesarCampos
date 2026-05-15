<?php

declare(strict_types=1);

namespace App\Patrones\Observer\Observadores;

use App\Models\CitaDental;
use App\Patrones\Observer\IObservadorCitaDental;
use Illuminate\Support\Facades\Log;

class ActualizadorPanelAdministrativo implements IObservadorCitaDental
{
    public function alRegistrarCita(CitaDental $cita): void
    {
        Log::info("PANEL ADMINISTRATIVO: Actualizando vista de recepción con la nueva cita ID #{$cita->id}.");
    }
}
