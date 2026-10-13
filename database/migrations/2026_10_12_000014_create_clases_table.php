<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clases', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 80); // Yoga, Spinning, Funcional...
            $table->text('descripcion')->nullable();
            $table->unsignedInteger('duracion_min');
            $table->boolean('activa')->default(true);
        });

        DB::statement('ALTER TABLE clases ADD CONSTRAINT chk_clases_1 CHECK (duracion_min > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('clases');
    }
};
