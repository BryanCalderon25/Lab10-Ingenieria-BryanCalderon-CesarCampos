<?php

declare(strict_types=1);

namespace App\Patrones\Strategy;

interface IAlgoritmoTratamiento
{
    /**
     * @param array<string, mixed> $datosPaciente
     */
    public function ejecutar(array $datosPaciente): ResultadoTratamiento;
}
