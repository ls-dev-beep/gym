<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->string('nombre', 100);
            $table->string('tipo', 50)->nullable();
            $table->string('codigo', 40)->nullable()->unique();
            $table->string('estado', 20)->default('operativo');
            $table->date('fecha_adquisicion')->nullable();
            $table->decimal('costo', 10, 2)->nullable();
            $table->text('notas')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activos');
    }
};