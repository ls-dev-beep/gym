<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medidas_corporales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('socio_id')->constrained('socios');
            $table->date('medido_en')->default(DB::raw('(CURRENT_DATE)'));
            $table->decimal('peso_kg', 5, 2)->nullable();
            $table->decimal('estatura_cm', 5, 1)->nullable();
            $table->decimal('grasa_pct', 4, 1)->nullable();
            $table->decimal('cintura_cm', 5, 1)->nullable();
            $table->decimal('pecho_cm', 5, 1)->nullable();
            $table->string('notas')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medidas_corporales');
    }
};
