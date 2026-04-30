<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('acreedores')) {
            return;
        }

        $datos = [
            'nombre'      => 'AINAHI',
            'id_acreedor' => 'ES8500054831392J',
            'iban'        => 'ES9121000418450200051332',
            'bic'         => 'CAIXESBBXXX',
            'pais'        => 'ES',
            'updated_at'  => now(),
        ];

        $existe = DB::table('acreedores')->first();
        if ($existe) {
            DB::table('acreedores')->where('id', $existe->id)->update($datos);
        } else {
            DB::table('acreedores')->insert(array_merge($datos, [
                'created_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        // No-op: no revertimos datos de configuración.
    }
};
