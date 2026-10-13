<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Socio extends Model
{
    protected $table = 'socios';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'activo' => 'boolean',
            'fecha_registro' => 'date',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }

    public function membresias(): HasMany
    {
        return $this->hasMany(Membresia::class, 'socio_id');
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'socio_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'socio_id');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'socio_id');
    }

    public function reservaciones(): HasMany
    {
        return $this->hasMany(Reservacion::class, 'socio_id');
    }

    public function rutinas(): HasMany
    {
        return $this->hasMany(Rutina::class, 'socio_id');
    }

    public function medidasCorporales(): HasMany
    {
        return $this->hasMany(MedidaCorporal::class, 'socio_id');
    }

    public function notificaciones(): HasMany
    {
        return $this->hasMany(Notificacion::class, 'socio_id');
    }
}
