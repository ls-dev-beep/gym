<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('socio_id')->constrained('socios');
            $table->foreignId('membresia_id')->nullable()->constrained('membresias');
            $table->foreignId('venta_id')->nullable()->constrained('ventas');
            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->decimal('monto', 10, 2);
            $table->enum('metodo', ['efectivo', 'tarjeta', 'transferencia', 'otro']);
            $table->enum('estado', ['pendiente', 'pagado', 'cancelado', 'reembolsado'])->default('pagado');
            $table->string('referencia', 100)->nullable();
            $table->dateTime('pagado_en')->useCurrent();
            $table->string('notas')->nullable();
            $table->index('pagado_en', 'idx_pagos_fecha');
        });

        DB::statement('ALTER TABLE pagos ADD CONSTRAINT chk_pagos_1 CHECK (monto > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
