<?php

declare(strict_types=1);

namespace App\Patrones\FactoryMethod\Productos;

use App\Patrones\FactoryMethod\TratamientoDental;

class LimpiezaDental extends TratamientoDental
{
    public function __construct()
    {
        parent::__construct('Limpieza Dental Profunda', 45000.00);
    }

    public function obtenerDescripcion(): string
    {
        return "Eliminación de placa bacteriana y sarro para prevenir enfermedades gingivales.";
    }

    public function calcularCostoFinal(): float
    {
        return $this->precioBase; // Sin cargos adicionales
    }
}
