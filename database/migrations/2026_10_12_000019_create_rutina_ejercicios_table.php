<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rutina_ejercicios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rutina_id')->constrained('rutinas')->cascadeOnDelete();
            $table->foreignId('ejercicio_id')->constrained('ejercicios');
            $table->unsignedTinyInteger('dia');
            $table->unsignedTinyInteger('series')->nullable();
            $table->string('repeticiones', 20)->nullable();
            $table->unsignedInteger('descanso_seg')->nullable();
            $table->unsignedTinyInteger('orden')->default(1);
        });

        DB::statement('ALTER TABLE rutina_ejercicios ADD CONSTRAINT chk_rutina_ejercicios_1 CHECK (dia BETWEEN 1 AND 7)');
    }

    public function down(): void
    {
        Schema::dropIfExists('rutina_ejercicios');
    }
};
