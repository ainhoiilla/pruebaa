<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('remesas', function (Blueprint $table) {
            $table->date('fecha_cobro')->nullable()->after('fecha_fin');
        });
    }

    public function down(): void
    {
        Schema::table('remesas', function (Blueprint $table) {
            $table->dropColumn('fecha_cobro');
        });
    }
};
