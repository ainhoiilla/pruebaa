<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    /**
     * Crea el usuario global (superadmin) si no existe.
     * Este es el único usuario que puede gestionar otras cuentas.
     *
     * Credenciales por defecto:
     *   email:    superadmin@piscina.com
     *   password: SuperAdmin2026!
     *
     * Cámbialas tras el primer login.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@piscina.com'],
            [
                'name'     => 'Usuario Global',
                'password' => Hash::make('SuperAdmin2026!'),
                'role'     => 'superadmin',
            ]
        );
    }
}
