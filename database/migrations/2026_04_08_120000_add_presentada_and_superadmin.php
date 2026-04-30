<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        // Ampliamos el enum de estado de las remesas para incluir 'presentada'.
        DB::statement("ALTER TABLE remesas MODIFY COLUMN estado ENUM('pendiente','presentada','enviada') NOT NULL DEFAULT 'pendiente'");

        // Añadimos rol 'superadmin' (usuario global) al enum de users si es enum,
        // o simplemente aceptamos cualquier string si la columna ya es string.
        try {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin','admin','usuario') NOT NULL DEFAULT 'usuario'");
        } catch (\Throwable $e) {
            // Si la columna no es enum, no hacemos nada especial.
        }
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE remesas MODIFY COLUMN estado ENUM('pendiente','enviada') NOT NULL DEFAULT 'pendiente'");
        try {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','usuario') NOT NULL DEFAULT 'usuario'");
        } catch (\Throwable $e) {
            //
        }
    }
};
