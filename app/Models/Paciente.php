<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'cedula',
        'nombre_completo',
        'correo_electronico',
        'telefono',
        'clinica_id',
    ];

    protected $casts = [
        'clinica_id' => 'integer',
    ];
}
