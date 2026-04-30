<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Elimina el rol 'usuario'. A partir de ahora solo existen
     * 'superadmin' (único, global) y 'admin'.
     *
     * Cualquier usuario con rol 'usuario' se promociona a 'admin'.
     */
    public function up(): void
    {
        // Convertir cualquier 'usuario' existente en 'admin'.
        DB::table('users')->where('role', 'usuario')->update(['role' => 'admin']);

        // Reducir el enum a solo superadmin/admin con default admin.
        try {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin','admin') NOT NULL DEFAULT 'admin'");
        } catch (\Throwable $e) {
            // En SQLite u otros motores sin ENUM, no hacemos nada.
        }
    }

    public function down(): void
    {
        try {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin','admin','usuario') NOT NULL DEFAULT 'usuario'");
        } catch (\Throwable $e) {
            // Igual que arriba, ignoramos en motores sin ENUM.
        }
    }
};
