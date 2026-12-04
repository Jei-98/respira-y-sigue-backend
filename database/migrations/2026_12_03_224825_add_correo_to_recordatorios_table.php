<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recordatorios', function (Blueprint $table) {
            // Días en que se repite: ["lun","mar",...]. Vacío = todos los días.
            $table->json('dias')->nullable()->after('hora');
            // Si el usuario quiere el aviso por correo.
            $table->boolean('notificar_correo')->default(false)->after('dias');
            // Cuándo se envió por última vez (para no enviarlo dos veces el mismo día).
            $table->timestamp('ultimo_envio')->nullable()->after('activo');
        });
    }

    public function down(): void
    {
        Schema::table('recordatorios', function (Blueprint $table) {
            $table->dropColumn(['dias', 'notificar_correo', 'ultimo_envio']);
        });
    }
};