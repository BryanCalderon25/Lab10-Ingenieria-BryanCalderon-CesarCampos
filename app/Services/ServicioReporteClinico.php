<?php

declare(strict_types=1);

namespace App\Services;

use App\Patrones\Repository\IRepositorioPaciente;

/**
 * Servicio que cumple con el principio de Inversión de Dependencias.
 * Depende de una abstracción (Interfaz) y no de Eloquent directamente.
 */
class ServicioReporteClinico
{
    public function __construct(
        private readonly IRepositorioPaciente $repositorio
    ) {}

    public function generarResumenPorCedula(string $cedula): array
    {
        // El servicio no sabe si los datos vienen de MySQL, MongoDB o un Array en memoria.
        $paciente = $this->repositorio->buscarPorCedula($cedula);

        if (!$paciente) {
            return ['error' => 'Paciente no localizado en el sistema nacional.'];
        }

        return [
            'fecha_reporte' => now()->toDateTimeString(),
            'paciente' => $paciente->nombre_completo,
            'identificacion' => $paciente->cedula,
            'estado_clinico' => 'Activo',
            'fuente_datos' => get_class($this->repositorio) // Solo para fines demostrativos del patrón
        ];
    }
}
