<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('frases', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('dia_semana')->unique(); // 0 = domingo ... 6 = sábado
            $table->string('texto');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frases');
    }
};
