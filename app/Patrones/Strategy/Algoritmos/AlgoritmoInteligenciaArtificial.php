<?php

declare(strict_types=1);

namespace App\Patrones\Strategy\Algoritmos;

use App\Patrones\Strategy\IAlgoritmoTratamiento;
use App\Patrones\Strategy\ResultadoTratamiento;
use Exception;

class AlgoritmoInteligenciaArtificial implements IAlgoritmoTratamiento
{
    public function ejecutar(array $datosPaciente): ResultadoTratamiento
    {
        // Simulamos una llamada HTTP o proceso pesado de IA
        // En una implementación real, aquí se usaría un cliente HTTP
        
        $errorSimulado = false; // Cambiar para probar fallback
        
        if ($errorSimulado) {
            throw new Exception("Error en la conexión con el servidor de IA.");
        }

        return new ResultadoTratamiento(
            'Ortodoncia Invisible (Invisalign)',
            98,
            'IA - Red Neuronal Convolucional'
        );
    }
}
