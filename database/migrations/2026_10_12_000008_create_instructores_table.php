<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->unique()->constrained('usuarios');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->string('nombre', 80);
            $table->string('apellidos', 100);
            $table->string('telefono', 20)->nullable();
            $table->string('especialidad', 100)->nullable();
            $table->boolean('activo')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructores');
    }
};
