<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej: Nutricionista, Fisioterapeuta
            $table->string('slug')->unique(); // Ej: nutricionista, fisio (para código)
            $table->boolean('puede_gestionar_citas')->default(false);
            $table->boolean('puede_ver_historial')->default(false);
            $table->boolean('puede_gestionar_pacientes')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('roles');
    }
};