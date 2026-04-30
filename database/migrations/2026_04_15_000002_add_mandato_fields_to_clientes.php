<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->string('referencia_mandato', 50)->nullable()->after('iban');
            $table->date('fecha_firma_mandato')->nullable()->after('referencia_mandato');
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn(['referencia_mandato', 'fecha_firma_mandato']);
        });
    }
};
