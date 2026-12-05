<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LineaAyuda extends Model
{
    protected $table = 'lineas_ayuda';

    protected $fillable = [
        'nombre',
        'telefono',
        'descripcion',
        'url',
        'orden',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }
}
