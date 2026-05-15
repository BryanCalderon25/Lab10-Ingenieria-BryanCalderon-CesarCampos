<?php

declare(strict_types=1);

namespace App\Patrones\Repository\Implementaciones;

use App\Models\Paciente;
use App\Patrones\Repository\IRepositorioPaciente;

class RepositorioPacienteEnMemoria implements IRepositorioPaciente
{
    /**
     * @var array<string, Paciente>
     */
    private array $pacientes = [];

    public function buscarPorCedula(string $cedula): ?Paciente
    {
        return $this->pacientes[$cedula] ?? null;
    }

    public function buscarTodosPorClinica(int $clinicaId): array
    {
        return array_values(array_filter(
            $this->pacientes,
            fn(Paciente $p) => $p->clinica_id === $clinicaId
        ));
    }

    public function guardar(Paciente $paciente): void
    {
        $this->pacientes[$paciente->cedula] = $paciente;
    }

    public function eliminar(int $id): void
    {
        foreach ($this->pacientes as $key => $paciente) {
            if ($paciente->id === $id) {
                unset($this->pacientes[$key]);
                break;
            }
        }
    }
}
