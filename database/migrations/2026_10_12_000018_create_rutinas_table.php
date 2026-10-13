<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rutinas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('socio_id')->constrained('socios');
            $table->foreignId('instructor_id')->nullable()->constrained('instructores');
            $table->string('nombre', 100);
            $table->string('objetivo', 100)->nullable();
            $table->date('fecha_inicio')->default(DB::raw('(CURRENT_DATE)'));
            $table->date('fecha_fin')->nullable();
            $table->boolean('activa')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rutinas');
    }
};
