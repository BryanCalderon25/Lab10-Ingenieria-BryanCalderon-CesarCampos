<?php

declare(strict_types=1);

namespace App\Patrones\Repository;

use App\Models\Paciente;

interface IRepositorioPaciente
{
    public function buscarPorCedula(string $cedula): ?Paciente;

    /**
     * @return Paciente[]
     */
    public function buscarTodosPorClinica(int $clinicaId): array;

    public function guardar(Paciente $paciente): void;

    public function eliminar(int $id): void;
}
