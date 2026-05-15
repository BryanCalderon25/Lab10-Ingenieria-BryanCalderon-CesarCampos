<?php

declare(strict_types=1);

namespace Tests\Unit\Patrones;

use App\Models\Paciente;
use App\Patrones\Repository\Implementaciones\RepositorioPacienteEnMemoria;
use PHPUnit\Framework\TestCase;

class RepositoryTest extends TestCase
{
    public function test_debe_guardar_y_recuperar_paciente_en_memoria(): void
    {
        $repositorio = new RepositorioPacienteEnMemoria();
        
        $paciente = new Paciente([
            'cedula' => '1-1111-1111',
            'nombre_completo' => 'Juan Perez',
            'clinica_id' => 1
        ]);

        $repositorio->guardar($paciente);

        $recuperado = $repositorio->buscarPorCedula('1-1111-1111');

        $this->assertNotNull($recuperado);
        $this->assertEquals('Juan Perez', $recuperado->nombre_completo);
    }

    public function test_debe_filtrar_por_clinica(): void
    {
        $repositorio = new RepositorioPacienteEnMemoria();
        
        $repositorio->guardar(new Paciente(['cedula' => '1', 'clinica_id' => 10]));
        $repositorio->guardar(new Paciente(['cedula' => '2', 'clinica_id' => 10]));
        $repositorio->guardar(new Paciente(['cedula' => '3', 'clinica_id' => 20]));

        $pacientesClinica10 = $repositorio->buscarTodosPorClinica(10);

        $this->assertCount(2, $pacientesClinica10);
    }
}
