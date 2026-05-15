<?php

declare(strict_types=1);

namespace App\Patrones\FactoryMethod;

interface IFabricaTratamiento
{
    /**
     * @throws \App\Exceptions\TratamientoNoEncontradoException
     */
    public function crear(string $tipo): TratamientoDental;
}
