<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $row) {
            $row->id();
            $row->string('cedula')->unique();
            $row->string('nombre_completo');
            $row->string('correo_electronico');
            $row->string('telefono');
            $row->integer('clinica_id');
            $row->timestamps();
        });

        Schema::create('cita_dentals', function (Blueprint $row) {
            $row->id();
            $row->foreignId('paciente_id');
            $row->integer('odontologo_id');
            $row->dateTime('fecha_hora');
            $row->string('motivo');
            $row->string('estado');
            $row->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cita_dentals');
        Schema::dropIfExists('pacientes');
    }
};
