<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();

            // RELACIONES
            $table->unsignedBigInteger('id_usuario_FK');
            $table->unsignedBigInteger('id_profesional_FK');
            $table->unsignedBigInteger('id_servicio_FK');

            // DATOS DE LA CITA
            $table->dateTime('fecha');
            $table->string('tipo');   // online / presencial
            $table->string('estado')->default('pendiente');

            $table->timestamps();

            // FOREIGN KEYS (recomendado)
            $table->foreign('id_usuario_FK')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('id_profesional_FK')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('id_servicio_FK')
                ->references('id')
                ->on('servicios')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};