<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('horarios', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_profesional_FK')->constrained('users')->onDelete('cascade');
        $table->string('dia_semana'); // lunes, martes, etc.
        $table->time('hora_inicio');
        $table->time('hora_fin');
        $table->boolean('activo')->default(true);
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('horarios');
}
};
