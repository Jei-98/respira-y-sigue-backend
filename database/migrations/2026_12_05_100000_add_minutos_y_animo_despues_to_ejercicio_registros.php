<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ejercicio_registros', function (Blueprint $table) {
            $table->unsignedSmallInteger('minutos')->nullable()->after('ejercicio_id');
            $table->unsignedTinyInteger('animo_despues')->nullable()->after('minutos'); // 1 a 5
        });
    }

    public function down(): void
    {
        Schema::table('ejercicio_registros', function (Blueprint $table) {
            $table->dropColumn(['minutos', 'animo_despues']);
        });
    }
};
