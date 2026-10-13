<?php

namespace App\Services;

use App\Models\Asistencia;
use App\Models\Pago;
use App\Models\Socio;
use App\Models\Usuario;
use Illuminate\Support\Carbon;

class AccesoService
{
    /** Minutos durante los cuales un segundo escaneo se considera repetido. */
    public const VENTANA_REPETIDO_MIN = 2;

    /**
     * Valida si el socio puede entrar y registra el intento.
     * Devuelve un arreglo con el resultado para mostrarlo en pantalla.
     */
    public function registrar(Socio $socio, Usuario $usuario, string $metodo = 'qr'): array
    {
        $hoy = today();
        $sucursalId = $usuario->sucursal_id ?? $socio->sucursal_id;

        $vigente = $socio->membresias()
            ->where('estado', 'activa')
            ->whereDate('fecha_inicio', '<=', $hoy)
            ->whereDate('fecha_fin', '>=', $hoy)
            ->orderByDesc('fecha_fin')
            ->first();

        $motivo = null;

        if (! $socio->activo) {
            $motivo = 'Socio inactivo';
        } elseif (
            $usuario->rol->nombre !== 'administrador'
            && $usuario->sucursal_id !== null
            && (int) $usuario->sucursal_id !== (int) $socio->sucursal_id
        ) {
            $motivo = 'Socio de otra sucursal';
        } elseif (! $vigente) {
            $motivo = $this->motivoSinMembresia($socio, $hoy);
        }

        $permitido = $motivo === null;

        // Evita registrar dos veces el mismo escaneo
        $repetido = false;
        if ($permitido) {
            $repetido = Asistencia::where('socio_id', $socio->id)
                ->where('permitido', true)
                ->where('entrada_en', '>=', now()->subMinutes(self::VENTANA_REPETIDO_MIN))
                ->exists();
        }

        if (! $repetido) {
            Asistencia::create([
                'socio_id' => $socio->id,
                'sucursal_id' => $sucursalId,
                'membresia_id' => $vigente?->id,
                'metodo' => $metodo,
                'permitido' => $permitido,
                'entrada_en' => now(),
            ]);
        }

        $adeudo = (float) Pago::where('socio_id', $socio->id)->where('estado', 'pendiente')->sum('monto');

        return [
            'socio_id' => $socio->id,
            'permitido' => $permitido,
            'motivo' => $motivo,
            'repetido' => $repetido,
            'plan' => $vigente?->plan?->nombre,
            'vence' => $vigente?->fecha_fin->format('d/m/Y'),
            'dias' => $vigente ? (int) $hoy->diffInDays($vigente->fecha_fin) : null,
            'adeudo' => $adeudo,
        ];
    }

    private function motivoSinMembresia(Socio $socio, Carbon $hoy): string
    {
        $programada = $socio->membresias()
            ->where('estado', 'activa')
            ->whereDate('fecha_inicio', '>', $hoy)
            ->orderBy('fecha_inicio')
            ->first();

        if ($programada) {
            return 'Su membresía empieza el ' . $programada->fecha_inicio->format('d/m/Y');
        }

        $ultima = $socio->membresias()->orderByDesc('fecha_fin')->first();

        if (! $ultima) {
            return 'Sin membresía';
        }

        if ($ultima->estado === 'cancelada') {
            return 'Membresía cancelada';
        }

        return 'Membresía vencida el ' . $ultima->fecha_fin->format('d/m/Y');
    }
}
