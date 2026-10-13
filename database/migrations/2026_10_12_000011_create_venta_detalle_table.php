<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venta_detalle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos');
            $table->unsignedInteger('cantidad');
            $table->decimal('precio_unitario', 10, 2);
        });

        DB::statement('ALTER TABLE venta_detalle ADD CONSTRAINT chk_venta_detalle_1 CHECK (cantidad > 0)');
        DB::statement('ALTER TABLE venta_detalle ADD CONSTRAINT chk_venta_detalle_2 CHECK (precio_unitario >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('venta_detalle');
    }
};
