<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->string('nombre', 100);
            $table->string('sku', 40)->nullable()->unique();
            $table->decimal('precio', 10, 2);
            $table->decimal('costo', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->integer('stock_minimo')->default(0);
            $table->boolean('activo')->default(true);
        });

        DB::statement('ALTER TABLE productos ADD CONSTRAINT chk_productos_1 CHECK (precio >= 0)');
        DB::statement('ALTER TABLE productos ADD CONSTRAINT chk_productos_2 CHECK (stock >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
