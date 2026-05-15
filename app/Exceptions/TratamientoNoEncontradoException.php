<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class TratamientoNoEncontradoException extends Exception
{
    public function __construct(string $tipo)
    {
        parent::__construct("El tratamiento dental de tipo '{$tipo}' no está registrado en el sistema.");
    }
}
