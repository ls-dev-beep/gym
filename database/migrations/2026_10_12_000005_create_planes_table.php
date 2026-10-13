<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 80); // Mensual, Trimestral, Anual...
            $table->text('descripcion')->nullable();
            $table->unsignedInteger('duracion_dias');
            $table->decimal('precio', 10, 2);
            $table->unsignedInteger('max_congelamientos')->default(0);
            $table->boolean('activo')->default(true);
        });

        DB::statement('ALTER TABLE planes ADD CONSTRAINT chk_planes_1 CHECK (duracion_dias > 0)');
        DB::statement('ALTER TABLE planes ADD CONSTRAINT chk_planes_2 CHECK (precio >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('planes');
    }
};
