<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bitacora', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios');
            $table->string('accion', 50); // INSERT, UPDATE, DELETE, LOGIN...
            $table->string('tabla', 50)->nullable();
            $table->unsignedBigInteger('registro_id')->nullable();
            $table->json('detalle')->nullable();
            $table->dateTime('creada_en')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora');
    }
};
