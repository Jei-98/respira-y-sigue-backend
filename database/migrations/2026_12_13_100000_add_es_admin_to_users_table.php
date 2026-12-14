<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * ADMINISTRADOR
 * 1. Agrega a la tabla users la columna es_admin (sí/no).
 * 2. Crea el usuario administrador (o, si ese correo ya existe, lo vuelve administrador).
 *
 * El correo y la contraseña se pueden cambiar en el .env con ADMIN_EMAIL y ADMIN_PASSWORD
 * ANTES de encender la app por primera vez con esta versión.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('es_admin')->default(false)->after('genero');
        });

        $correo = env('ADMIN_EMAIL', 'admin@respirasigue.com');

        if (DB::table('users')->where('email', $correo)->exists()) {
            DB::table('users')->where('email', $correo)->update(['es_admin' => true]);

            return;
        }

        DB::table('users')->insert([
            'name' => 'Administrador',
            'email' => $correo,
            'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin2026*')),
            'es_admin' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('es_admin');
        });
    }
};
