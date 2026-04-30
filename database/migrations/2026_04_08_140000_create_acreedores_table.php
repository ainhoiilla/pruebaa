<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acreedores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 140);
            $table->string('id_acreedor', 35); // Creditor Scheme Identifier (ES..ZZZ..)
            $table->string('iban', 34);
            $table->string('bic', 11)->nullable();
            $table->string('pais', 2)->default('ES');
            $table->string('direccion_linea1', 140)->nullable();
            $table->string('direccion_linea2', 140)->nullable();
            $table->timestamps();
        });

        // Semilla con los valores actuales hardcodeados
        DB::table('acreedores')->insert([
            'nombre'       => 'Ainhoa',
            'id_acreedor'  => 'ES85000ZZZ05483139J',
            'iban'         => 'ES9121000418450200051332',
            'bic'          => 'CAIXESBBXXX',
            'pais'         => 'ES',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('acreedores');
    }
};
