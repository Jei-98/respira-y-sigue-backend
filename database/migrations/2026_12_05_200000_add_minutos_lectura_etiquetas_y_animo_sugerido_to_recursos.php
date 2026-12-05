<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recursos', function (Blueprint $table) {
            $table->unsignedSmallInteger('minutos_lectura')->nullable()->after('url');
            $table->string('etiquetas')->nullable()->after('minutos_lectura');            // separadas por coma
            $table->unsignedTinyInteger('animo_sugerido')->nullable()->after('etiquetas'); // ánimo (1 a 5) al que más ayuda
        });
    }

    public function down(): void
    {
        Schema::table('recursos', function (Blueprint $table) {
            $table->dropColumn(['minutos_lectura', 'etiquetas', 'animo_sugerido']);
        });
    }
};
