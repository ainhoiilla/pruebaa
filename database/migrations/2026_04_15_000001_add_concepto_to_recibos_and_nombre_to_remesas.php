<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Concepto en recibos
        Schema::table('recibos', function (Blueprint $table) {
            $table->string('concepto', 255)->nullable()->after('importe');
        });

        // 2) Nombre de la remesa
        Schema::table('remesas', function (Blueprint $table) {
            $table->string('nombre', 150)->nullable()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('recibos', function (Blueprint $table) {
            $table->dropColumn('concepto');
        });
        Schema::table('remesas', function (Blueprint $table) {
            $table->dropColumn('nombre');
        });
    }
};
