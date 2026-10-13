<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->foreignId('socio_id')->nullable()->constrained('socios');
            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->decimal('total', 10, 2);
            $table->dateTime('vendida_en')->useCurrent();
        });

        DB::statement('ALTER TABLE ventas ADD CONSTRAINT chk_ventas_1 CHECK (total >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
