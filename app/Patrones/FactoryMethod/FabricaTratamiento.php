<?php

declare(strict_types=1);

namespace App\Patrones\FactoryMethod;

use App\Exceptions\TratamientoNoEncontradoException;
use App\Patrones\FactoryMethod\Productos\BlanqueamientoDental;
use App\Patrones\FactoryMethod\Productos\Endodoncia;
use App\Patrones\FactoryMethod\Productos\LimpiezaDental;
use App\Patrones\FactoryMethod\Productos\Ortodoncia;

/**
 * Creador Concreto: Implementa el método fábrica para devolver una instancia de un producto concreto.
 */
class FabricaTratamiento implements IFabricaTratamiento
{
    /**
     * Mapeo de tipos de tratamiento a clases concretas.
     * Cumple con el principio Open/Closed al permitir extensiones sin modificar lógica de switch.
     */
    private array $mapaTratamientos = [
        'limpieza' => LimpiezaDental::class,
        'endodoncia' => Endodoncia::class,
        'ortodoncia' => Ortodoncia::class,
        'blanqueamiento' => BlanqueamientoDental::class,
    ];

    public function crear(string $tipo): TratamientoDental
    {
        $tipoNormalizado = strtolower($tipo);

        if (!isset($this->mapaTratamientos[$tipoNormalizado])) {
            throw new TratamientoNoEncontradoException($tipo);
        }

        $claseTratamiento = $this->mapaTratamientos[$tipoNormalizado];

        return new $claseTratamiento();
    }
}
