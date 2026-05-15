<?php

declare(strict_types=1);

namespace App\Patrones\Strategy;

/**
 * Value Object: Representa el resultado de una estrategia.
 * Uso de PHP 8.4 readonly para inmutabilidad total sin setters.
 */
readonly class ResultadoTratamiento
{
    public function __construct(
        public string $tratamientoRecomendado,
        public int $porcentajeConfianza,
        public string $metodoUtilizado
    ) {}
}
