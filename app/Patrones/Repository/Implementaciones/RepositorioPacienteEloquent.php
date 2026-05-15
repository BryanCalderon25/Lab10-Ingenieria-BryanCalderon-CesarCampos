<?php

declare(strict_types=1);

namespace App\Patrones\Repository\Implementaciones;

use App\Models\Paciente;
use App\Patrones\Repository\IRepositorioPaciente;

class RepositorioPacienteEloquent implements IRepositorioPaciente
{
    public function buscarPorCedula(string $cedula): ?Paciente
    {
        /** @var Paciente|null $paciente */
        $paciente = Paciente::where('cedula', $cedula)->first();
        return $paciente;
    }

    public function buscarTodosPorClinica(int $clinicaId): array
    {
        return Paciente::where('clinica_id', $clinicaId)->get()->all();
    }

    public function guardar(Paciente $paciente): void
    {
        $paciente->save();
    }

    public function eliminar(int $id): void
    {
        Paciente::destroy($id);
    }
}
