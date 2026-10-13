<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    protected $table = 'pagos';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'pagado_en' => 'datetime',
        ];
    }

    public function socio(): BelongsTo
    {
        return $this->belongsTo(Socio::class, 'socio_id');
    }

    public function membresia(): BelongsTo
    {
        return $this->belongsTo(Membresia::class, 'membresia_id');
    }

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /** [texto, clase de color] para mostrar el estado. */
    public function estadoVisible(): array
    {
        return match ($this->estado) {
            'pagado' => ['Pagado', 'text-marca'],
            'pendiente' => ['Pendiente', 'text-peligro'],
            'cancelado' => ['Cancelado', 'text-suave'],
            'reembolsado' => ['Reembolsado', 'text-suave'],
            default => [ucfirst($this->estado), 'text-suave'],
        };
    }

    public function folio(): string
    {
        return 'P-' . str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public function concepto(): string
    {
        if ($this->membresia) {
            return 'Membresía ' . $this->membresia->plan->nombre
                . ' (' . $this->membresia->fecha_inicio->format('d/m/Y')
                . ' al ' . $this->membresia->fecha_fin->format('d/m/Y') . ')';
        }

        if ($this->venta_id) {
            return 'Venta #' . $this->venta_id;
        }

        return 'Pago';
    }
}
