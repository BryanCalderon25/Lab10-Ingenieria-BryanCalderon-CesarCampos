<?php

declare(strict_types=1);

namespace App\Patrones\FactoryMethod\Productos;

use App\Patrones\FactoryMethod\TratamientoDental;

class Ortodoncia extends TratamientoDental
{
    public function __construct()
    {
        parent::__construct('Tratamiento de Ortodoncia', 850000.00);
    }

    public function obtenerDescripcion(): string
    {
        return "Corrección de la posición de los dientes mediante brackets o alineadores.";
    }

    public function calcularCostoFinal(): float
    {
        // Costo base más cargo por materiales especializados
        return $this->precioBase + 50000.00;
    }
}
