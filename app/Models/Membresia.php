<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Membresia extends Model
{
    protected $table = 'membresias';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'creada_en' => 'datetime',
        ];
    }

    public function socio(): BelongsTo
    {
        return $this->belongsTo(Socio::class, 'socio_id');
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    public function congelamientos(): HasMany
    {
        return $this->hasMany(Congelamiento::class, 'membresia_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'membresia_id');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'membresia_id');
    }

    /** Estado que se muestra al usuario (considera las fechas, no solo la columna). */
    public function estadoVisible(): array
    {
        if ($this->estado === 'activa') {
            if ($this->fecha_fin->lt(today())) {
                return ['Vencida', 'text-peligro'];
            }
            if ($this->fecha_inicio->gt(today())) {
                return ['Programada', 'text-suave'];
            }

            return ['Vigente', 'text-marca'];
        }

        return [ucfirst($this->estado), 'text-suave'];
    }
}
