<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recibos', function (Blueprint $table) {
            $table->string('end_to_end_id', 64)->nullable()->after('estado')->index();
            $table->string('motivo_devolucion', 8)->nullable()->after('end_to_end_id');
            $table->date('fecha_estado')->nullable()->after('motivo_devolucion');
        });
    }

    public function down(): void
    {
        Schema::table('recibos', function (Blueprint $table) {
            $table->dropColumn(['end_to_end_id', 'motivo_devolucion', 'fecha_estado']);
        });
    }
};
