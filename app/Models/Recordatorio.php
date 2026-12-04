<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recordatorio extends Model
{
    protected $table = 'recordatorios';

    protected $fillable = [
        'user_id',
        'icono',
        'titulo',
        'hora',
        'dias',
        'notificar_correo',
        'activo',
        'ultimo_envio',
    ];

    protected function casts(): array
    {
        return [
            'dias' => 'array',              // en la base es JSON, en PHP es una lista
            'notificar_correo' => 'boolean',
            'activo' => 'boolean',
            'ultimo_envio' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}