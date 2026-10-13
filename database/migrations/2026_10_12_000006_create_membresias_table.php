<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membresias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('socio_id')->constrained('socios');
            $table->foreignId('plan_id')->constrained('planes');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->enum('estado', ['activa', 'congelada', 'vencida', 'cancelada'])->default('activa');
            $table->decimal('precio_final', 10, 2); // tras descuentos
            $table->dateTime('creada_en')->useCurrent();
            $table->index(['estado', 'fecha_fin'], 'idx_membresias_estado_fin');
        });

        DB::statement('ALTER TABLE membresias ADD CONSTRAINT chk_membresias_1 CHECK (fecha_fin >= fecha_inicio)');
        DB::statement('ALTER TABLE membresias ADD CONSTRAINT chk_membresias_2 CHECK (precio_final >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('membresias');
    }
};
