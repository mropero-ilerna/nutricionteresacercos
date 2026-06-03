<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('notas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_cita_FK')->constrained('citas')->onDelete('cascade');
        $table->foreignId('id_profesional_FK')->constrained('users')->onDelete('cascade');
        $table->text('contenido');
        $table->boolean('privada')->default(false); // Si es true, solo la ve quien la escribió
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notas');
    }
};
