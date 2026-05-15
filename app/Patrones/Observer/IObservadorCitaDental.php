<?php

declare(strict_types=1);

namespace App\Patrones\Observer;

use App\Models\CitaDental;

interface IObservadorCitaDental
{
    public function alRegistrarCita(CitaDental $cita): void;
}
