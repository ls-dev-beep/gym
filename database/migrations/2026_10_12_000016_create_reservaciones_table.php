<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_id')->constrained('sesiones_clase');
            $table->foreignId('socio_id')->constrained('socios');
            $table->enum('estado', ['reservada', 'asistio', 'no_asistio', 'cancelada', 'lista_espera'])->default('reservada');
            $table->dateTime('creada_en')->useCurrent();
            $table->unique(['sesion_id', 'socio_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservaciones');
    }
};
