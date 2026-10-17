<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rutinas', function (Blueprint $table) {
            // Hacer socio_id nullable
            $table->foreignId('socio_id')->nullable()->change();

            // Campo para el contenido de la rutina (ejercicios, series, repeticiones, etc.)
            $table->text('contenido')->nullable()->after('objetivo');
        });
    }

    public function down(): void
    {
        Schema::table('rutinas', function (Blueprint $table) {
            $table->foreignId('socio_id')->nullable(false)->change();
            $table->dropColumn('contenido');
        });
    }
};