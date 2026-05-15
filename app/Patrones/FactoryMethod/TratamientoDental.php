<?php

declare(strict_types=1);

namespace App\Patrones\FactoryMethod;

/**
 * Producto Abstracto: Define la interfaz de los objetos que crea el método fábrica.
 */
abstract class TratamientoDental
{
    public function __construct(
        protected readonly string $nombre,
        protected readonly float $precioBase
    ) {}

    abstract public function obtenerDescripcion(): string;
    
    abstract public function calcularCostoFinal(): float;

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
