<?php

declare(strict_types=1);

namespace Tests\Unit\Patrones;

use App\Models\CitaDental;
use App\Patrones\Observer\IObservadorCitaDental;
use App\Patrones\Observer\SujetoCitaDental;
use PHPUnit\Framework\TestCase;

class ObserverTest extends TestCase
{
    public function test_debe_notificar_a_todos_los_suscriptores(): void
    {
        $sujeto = new SujetoCitaDental();
        
        // Creamos dos Mocks de observadores
        $observador1 = $this->createMock(IObservadorCitaDental::class);
        $observador2 = $this->createMock(IObservadorCitaDental::class);

        // Esperamos que el método alRegistrarCita se llame exactamente una vez en cada uno
        $observador1->expects($this->once())->method('alRegistrarCita');
        $observador2->expects($this->once())->method('alRegistrarCita');

        $sujeto->suscribir($observador1);
        $sujeto->suscribir($observador2);

        $cita = new CitaDental(['id' => 100]);
        $sujeto->notificar($cita);
    }

    public function test_no_debe_notificar_a_observadores_desuscritos(): void
    {
        $sujeto = new SujetoCitaDental();
        $observador = $this->createMock(IObservadorCitaDental::class);

        $observador->expects($this->never())->method('alRegistrarCita');

        $sujeto->suscribir($observador);
        $sujeto->desuscribir($observador);

        $sujeto->notificar(new CitaDental());
    }
}
