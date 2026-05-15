<?php

declare(strict_types=1);

namespace App\Patrones\Strategy\Algoritmos;

use App\Patrones\Strategy\IAlgoritmoTratamiento;
use App\Patrones\Strategy\ResultadoTratamiento;

class AlgoritmoReglasClinicas implements IAlgoritmoTratamiento
{
    public function ejecutar(array $datosPaciente): ResultadoTratamiento
    {
        // Basado en reglas fijas: si tiene dolor -> endodoncia, si no -> limpieza
        $tratamiento = ($datosPaciente['tiene_dolor'] ?? false) ? 'Endodoncia' : 'Limpieza Dental';

        return new ResultadoTratamiento(
            $tratamiento,
            85,
            'Reglas Clínicas Deterministas'
        );
    }
}
