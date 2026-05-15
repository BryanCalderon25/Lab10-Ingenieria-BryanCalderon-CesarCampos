<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitaDental extends Model
{
    protected $fillable = [
        'paciente_id',
        'odontologo_id',
        'fecha_hora',
        'motivo',
        'estado',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
    ];
}
