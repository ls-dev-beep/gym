<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('socios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->unique()->constrained('usuarios');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->string('codigo', 20)->unique(); // folio / QR
            $table->string('nombre', 80);
            $table->string('apellidos', 100);
            $table->date('fecha_nacimiento')->nullable();
            $table->string('sexo', 15)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('correo', 150)->nullable();
            $table->string('foto_url')->nullable();
            $table->string('contacto_emergencia', 100)->nullable();
            $table->string('telefono_emergencia', 20)->nullable();
            $table->text('observaciones')->nullable();
            $table->boolean('activo')->default(true);
            $table->date('fecha_registro')->default(DB::raw('(CURRENT_DATE)'));
            $table->index(['apellidos', 'nombre'], 'idx_socios_nombre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('socios');
    }
};
