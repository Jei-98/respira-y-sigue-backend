<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lineas_ayuda', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('telefono', 40);
            $table->text('descripcion');
            $table->string('url')->nullable();
            $table->unsignedSmallInteger('orden')->default(0);   // menor número = aparece primero
            $table->boolean('activo')->default(true);            // false = no se muestra, sin borrarla
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lineas_ayuda');
    }
};
