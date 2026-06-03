<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->foreignId('id_tipo_sesion_FK')
                  ->nullable()
                  ->after('id_servicio_FK')
                  ->constrained('tipo_sesions')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->dropForeign(['id_tipo_sesion_FK']);
            $table->dropColumn('id_tipo_sesion_FK');
        });
    }
};