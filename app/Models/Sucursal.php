<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sucursal extends Model
{
    protected $table = 'sucursales';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
            'creada_en' => 'datetime',
        ];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'sucursal_id');
    }

    public function socios(): HasMany
    {
        return $this->hasMany(Socio::class, 'sucursal_id');
    }

    public function instructores(): HasMany
    {
        return $this->hasMany(Instructor::class, 'sucursal_id');
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'sucursal_id');
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'sucursal_id');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'sucursal_id');
    }

    public function sesionesClase(): HasMany
    {
        return $this->hasMany(SesionClase::class, 'sucursal_id');
    }
}
