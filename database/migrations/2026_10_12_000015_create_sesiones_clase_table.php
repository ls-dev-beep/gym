<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesiones_clase', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clase_id')->constrained('clases');
            $table->foreignId('instructor_id')->constrained('instructores');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->dateTime('inicia_en');
            $table->unsignedInteger('cupo_maximo');
            $table->boolean('cancelada')->default(false);
            $table->index('inicia_en', 'idx_sesiones_inicio');
        });

        DB::statement('ALTER TABLE sesiones_clase ADD CONSTRAINT chk_sesiones_clase_1 CHECK (cupo_maximo > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('sesiones_clase');
    }
};
