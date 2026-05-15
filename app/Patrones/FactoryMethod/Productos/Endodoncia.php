<?php

declare(strict_types=1);

namespace App\Patrones\FactoryMethod\Productos;

use App\Patrones\FactoryMethod\TratamientoDental;

class Endodoncia extends TratamientoDental
{
    public function __construct()
    {
        parent::__construct('Tratamiento de Endodoncia', 120000.00);
    }

    public function obtenerDescripcion(): string
    {
        return "Tratamiento de conductos para salvar piezas dentales con pulpa dañada.";
    }

    public function calcularCostoFinal(): float
    {
        // Aplicamos un impuesto de salud del 2%
        return $this->precioBase * 1.02;
    }
}
