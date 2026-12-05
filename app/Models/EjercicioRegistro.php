<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EjercicioRegistro extends Model
{
    protected $table = 'ejercicio_registros';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'ejercicio_id',
        'minutos',
        'animo_despues',
        'completado_en',
    ];

    protected function casts(): array
    {
        return [
            'completado_en' => 'datetime',
        ];
    }
}
