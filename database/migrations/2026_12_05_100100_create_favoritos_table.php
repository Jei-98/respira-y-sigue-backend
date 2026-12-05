<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favoritos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('tipo', 20);                    // 'ejercicio' o 'recurso' (la L9 usa la misma tabla)
            $table->unsignedBigInteger('elemento_id');     // id del ejercicio o del recurso
            $table->timestamps();

            $table->unique(['user_id', 'tipo', 'elemento_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};
