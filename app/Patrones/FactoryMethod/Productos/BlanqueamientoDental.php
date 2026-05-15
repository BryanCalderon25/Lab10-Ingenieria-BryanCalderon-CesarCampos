<?php

declare(strict_types=1);

namespace App\Patrones\FactoryMethod\Productos;

use App\Patrones\FactoryMethod\TratamientoDental;

class BlanqueamientoDental extends TratamientoDental
{
    public function __construct()
    {
        parent::__construct('Blanqueamiento LED Profesional', 75000.00);
    }

    public function obtenerDescripcion(): string
    {
        return "Aclaramiento del tono de los dientes mediante tecnología LED y agentes químicos.";
    }

    public function calcularCostoFinal(): float
    {
        return $this->precioBase;
    }
}
