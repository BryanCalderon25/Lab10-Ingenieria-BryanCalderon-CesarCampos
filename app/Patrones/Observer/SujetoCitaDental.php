<?php

declare(strict_types=1);

namespace App\Patrones\Observer;

use App\Models\CitaDental;

class SujetoCitaDental
{
    /**
     * @var IObservadorCitaDental[]
     */
    private array $observadores = [];

    public function suscribir(IObservadorCitaDental $observador): void
    {
        $id = spl_object_hash($observador);
        $this->observadores[$id] = $observador;
    }

    public function desuscribir(IObservadorCitaDental $observador): void
    {
        $id = spl_object_hash($observador);
        unset($this->observadores[$id]);
    }

    public function notificar(CitaDental $cita): void
    {
        foreach ($this->observadores as $observador) {
            $observador->alRegistrarCita($cita);
        }
    }
}
