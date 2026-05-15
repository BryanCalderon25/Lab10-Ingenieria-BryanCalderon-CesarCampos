<?php

declare(strict_types=1);

namespace App\Patrones\Strategy\Algoritmos;

use App\Patrones\Strategy\IAlgoritmoTratamiento;
use App\Patrones\Strategy\ResultadoTratamiento;

class AlgoritmoEstadistico implements IAlgoritmoTratamiento
{
    public function ejecutar(array $datosPaciente): ResultadoTratamiento
    {
        return new ResultadoTratamiento(
            'Blanqueamiento Dental',
            70,
            'Análisis Estadístico por Tendencia de Edad'
        );
    }
}
