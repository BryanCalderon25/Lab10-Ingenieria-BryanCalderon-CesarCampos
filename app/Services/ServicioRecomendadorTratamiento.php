<?php

declare(strict_types=1);

namespace App\Services;

use App\Patrones\Strategy\IAlgoritmoTratamiento;
use App\Patrones\Strategy\ResultadoTratamiento;
use App\Patrones\Strategy\Algoritmos\AlgoritmoReglasClinicas;
use Exception;
use Illuminate\Support\Facades\Log;

/**
 * Contexto: Mantiene una referencia a un objeto Strategy y se comunica con él
 * a través de la interfaz IAlgoritmoTratamiento.
 */
class ServicioRecomendadorTratamiento
{
    private IAlgoritmoTratamiento $estrategia;

    public function __construct(IAlgoritmoTratamiento $estrategiaInicial)
    {
        $this->estrategia = $estrategiaInicial;
    }

    /**
     * Permite cambiar de estrategia en tiempo real.
     */
    public function cambiarEstrategia(IAlgoritmoTratamiento $nuevaEstrategia): void
    {
        $this->estrategia = $nuevaEstrategia;
    }

    /**
     * Ejecuta la recomendación aplicando lógica de Fallback si es necesario.
     */
    public function obtenerRecomendacion(array $datosPaciente): ResultadoTratamiento
    {
        try {
            return $this->estrategia->ejecutar($datosPaciente);
        } catch (Exception $e) {
            Log::warning("Estrategia fallida: " . $e->getMessage() . ". Aplicando Fallback a Reglas Clínicas.");
            
            // Fallback dinámico: si la IA falla, usamos Reglas Clínicas
            $fallback = new AlgoritmoReglasClinicas();
            return $fallback->ejecutar($datosPaciente);
        }
    }
}
