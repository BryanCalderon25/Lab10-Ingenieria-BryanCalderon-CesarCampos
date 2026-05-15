<?php

declare(strict_types=1);

namespace Tests\Unit\Patrones;

use App\Patrones\Strategy\Algoritmos\AlgoritmoInteligenciaArtificial;
use App\Patrones\Strategy\Algoritmos\AlgoritmoReglasClinicas;
use App\Services\ServicioRecomendadorTratamiento;
use PHPUnit\Framework\TestCase;

class StrategyTest extends TestCase
{
    public function test_debe_usar_estrategia_de_ia_por_defecto(): void
    {
        $contexto = new ServicioRecomendadorTratamiento(new AlgoritmoInteligenciaArtificial());
        
        $resultado = $contexto->obtenerRecomendacion(['tiene_dolor' => true]);

        $this->assertStringContainsString('IA', $resultado->metodoUtilizado);
        $this->assertEquals(98, $resultado->porcentajeConfianza);
    }

    public function test_debe_permitir_cambiar_estrategia_en_tiempo_real(): void
    {
        $contexto = new ServicioRecomendadorTratamiento(new AlgoritmoInteligenciaArtificial());
        
        // Cambiamos a reglas clínicas
        $contexto->cambiarEstrategia(new AlgoritmoReglasClinicas());
        
        $resultado = $contexto->obtenerRecomendacion(['tiene_dolor' => true]);

        $this->assertEquals('Reglas Clínicas Deterministas', $resultado->metodoUtilizado);
        $this->assertEquals('Endodoncia', $resultado->tratamientoRecomendado);
    }
}
