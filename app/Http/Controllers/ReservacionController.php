<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RestringeSucursal;
use App\Models\Reservacion;
use App\Models\SesionClase;
use App\Models\Socio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservacionController extends Controller
{
    use RestringeSucursal;

    private const OCUPAN_LUGAR = ['reservada', 'asistio', 'no_asistio'];

    /** Inscribe a un socio (por su codigo) en una sesion; si esta llena, lo manda a lista de espera. */
    public function store(Request $request, SesionClase $sesion): RedirectResponse
    {
        $this->restringirSucursalId($request, $sesion->sucursal_id, 'Esta sesión pertenece a otra sucursal.');

        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:50'],
        ], [
            'required' => 'Escribe el código del socio.',
            'max' => 'El código es demasiado largo.',
        ]);

        $socio = Socio::where('codigo', Str::upper(trim($datos['codigo'])))->first();

        if (! $socio) {
            return back()->withInput()->with('error', 'No existe un socio con ese código.');
        }

        return DB::transaction(function () use ($sesion, $socio) {
            // Se bloquea la sesion para que dos reservas a la vez no rebasen el cupo
            $sesion = SesionClase::with('clase')->whereKey($sesion->id)->lockForUpdate()->firstOrFail();

            if ($sesion->cancelada) {
                return back()->with('error', 'La sesión está cancelada.');
            }

            if ($sesion->inicia_en->isPast()) {
                return back()->with('error', 'La sesión ya comenzó.');
            }

            if (! $socio->activo) {
                return back()->with('error', 'El socio está inactivo.');
            }

            if (! $this->tieneMembresiaVigente($socio, $sesion)) {
                return back()->with('error', $socio->nombre . ' no tiene una membresía vigente para el '
                    . $sesion->inicia_en->format('d/m/Y') . '.');
            }

            $existente = Reservacion::where('sesion_id', $sesion->id)->where('socio_id', $socio->id)->first();

            if ($existente && $existente->estado !== 'cancelada') {
                return back()->with('error', 'El socio ya está inscrito en esta clase.');
            }

            $ocupados = Reservacion::where('sesion_id', $sesion->id)->whereIn('estado', self::OCUPAN_LUGAR)->count();
            $estado = $ocupados < $sesion->cupo_maximo ? 'reservada' : 'lista_espera';

            if ($existente) {
                $existente->update(['estado' => $estado, 'creada_en' => now()]);
            } else {
                Reservacion::create([
                    'sesion_id' => $sesion->id,
                    'socio_id' => $socio->id,
                    'estado' => $estado,
                    'creada_en' => now(),
                ]);
            }

            return back()->with('ok', $estado === 'reservada'
                ? "{$socio->nombre} quedó inscrito."
                : "La clase está llena: {$socio->nombre} quedó en lista de espera.");
        });
    }

    /** Cancela una reservacion y, si libera un lugar, sube al primero de la lista de espera. */
    public function cancelar(Request $request, Reservacion $reservacion): RedirectResponse
    {
        $reservacion->load('sesion.clase', 'socio');
        $sesion = $reservacion->sesion;
        $this->restringirSucursalId($request, $sesion->sucursal_id, 'Esta sesión pertenece a otra sucursal.');

        if (! in_array($reservacion->estado, ['reservada', 'lista_espera'], true)) {
            return back()->with('error', 'Esta reservación ya no se puede cancelar.');
        }

        if ($sesion->inicia_en->isPast()) {
            return back()->with('error', 'La sesión ya comenzó. Marca su asistencia en lugar de cancelar.');
        }

        $mensaje = 'Reservación cancelada.';

        DB::transaction(function () use ($reservacion, $sesion, &$mensaje) {
            SesionClase::whereKey($sesion->id)->lockForUpdate()->first();

            $liberaLugar = $reservacion->estado === 'reservada';
            $reservacion->update(['estado' => 'cancelada']);

            if (! $liberaLugar) {
                return;
            }

            // Sube a la persona que lleva mas tiempo esperando (y que aun tenga membresia vigente)
            while ($siguiente = Reservacion::with('socio')
                ->where('sesion_id', $sesion->id)
                ->where('estado', 'lista_espera')
                ->orderBy('creada_en')->orderBy('id')
                ->first()) {
                if ($siguiente->socio->activo && $this->tieneMembresiaVigente($siguiente->socio, $sesion)) {
                    $siguiente->update(['estado' => 'reservada']);
                    $mensaje .= ' Se confirmó a ' . $siguiente->socio->nombre . ' desde la lista de espera.';
                    break;
                }

                $siguiente->update(['estado' => 'cancelada']);
            }
        });

        return back()->with('ok', $mensaje);
    }

    /** Marca si el socio asistio o no a la clase (o deshace la marca). */
    public function asistencia(Request $request, Reservacion $reservacion): RedirectResponse
    {
        $reservacion->load('sesion.instructor');
        $sesion = $reservacion->sesion;
        $this->restringirSucursalId($request, $sesion->sucursal_id, 'Esta sesión pertenece a otra sucursal.');

        $usuario = $request->user();
        $rol = $usuario->rol->nombre;
        $permitido = in_array($rol, ['administrador', 'recepcion'], true)
            || ($rol === 'entrenador' && (int) $sesion->instructor?->usuario_id === (int) $usuario->id);

        if (! $permitido) {
            abort(403, 'Solo el instructor de la clase puede marcar la asistencia.');
        }

        $datos = $request->validate([
            'estado' => ['required', 'in:asistio,no_asistio,reservada'],
        ], [
            'required' => 'Falta indicar la asistencia.',
            'in' => 'El valor de asistencia no es válido.',
        ]);

        if ($sesion->cancelada || ! in_array($reservacion->estado, self::OCUPAN_LUGAR, true)) {
            return back()->with('error', 'No se puede marcar la asistencia de esta reservación.');
        }

        $reservacion->update(['estado' => $datos['estado']]);

        return back()->with('ok', 'Asistencia actualizada.');
    }

    // ------------------------------------------------------------------

    private function tieneMembresiaVigente(Socio $socio, SesionClase $sesion): bool
    {
        return $socio->membresias()
            ->where('estado', 'activa')
            ->whereDate('fecha_inicio', '<=', $sesion->inicia_en)
            ->whereDate('fecha_fin', '>=', $sesion->inicia_en)
            ->exists();
    }
}
