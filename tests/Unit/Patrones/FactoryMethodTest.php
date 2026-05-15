<?php

declare(strict_types=1);

namespace Tests\Unit\Patrones;

use App\Exceptions\TratamientoNoEncontradoException;
use App\Patrones\FactoryMethod\FabricaTratamiento;
use App\Patrones\FactoryMethod\Productos\LimpiezaDental;
use App\Patrones\FactoryMethod\TratamientoDental;
use PHPUnit\Framework\TestCase;

class FactoryMethodTest extends TestCase
{
    private FabricaTratamiento $fabrica;

    protected function setUp(): void
    {
        $this->fabrica = new FabricaTratamiento();
    }

    public function test_debe_crear_tratamiento_de_limpieza(): void
    {
        $tratamiento = $this->fabrica->crear('limpieza');

        $this->assertInstanceOf(LimpiezaDental::class, $tratamiento);
        $this->assertEquals('Limpieza Dental Profunda', $tratamiento->getNombre());
    }

    public function test_debe_lanzar_excepcion_si_el_tipo_no_existe(): void
    {
        $this->expectException(TratamientoNoEncontradoException::class);
        
        $this->fabrica->crear('cirugia_estetica_inexistente');
    }

    public function test_el_costo_final_de_endodoncia_incluye_impuesto(): void
    {
        $endodoncia = $this->fabrica->crear('endodoncia');
        
        // Precio base 120000 * 1.02 = 122400
        $this->assertEquals(122400.00, $endodoncia->calcularCostoFinal());
    }
}
