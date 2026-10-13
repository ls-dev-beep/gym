<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('socio_id')->constrained('socios');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->foreignId('membresia_id')->nullable()->constrained('membresias');
            $table->enum('metodo', ['qr', 'id', 'huella', 'manual'])->default('qr');
            $table->boolean('permitido'); // false = acceso denegado (vencida, etc.)
            $table->dateTime('entrada_en')->useCurrent();
            $table->dateTime('salida_en')->nullable();
            $table->index(['socio_id', 'entrada_en'], 'idx_asistencias_socio_fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
