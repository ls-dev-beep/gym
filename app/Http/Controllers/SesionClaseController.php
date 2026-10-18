<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RestringeSucursal;
use App\Models\Clase;
use App\Models\Instructor;
use App\Models\Reservacion;
use App\Models\SesionClase;
use App\Models\Socio;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SesionClaseController extends Controller
{
    use RestringeSucursal;

    private const OCUPAN_LUGAR = ['reservada', 'asistio', 'no_asistio'];

    /** Agenda semanal (de lunes a domingo). */
    public function index(Request $request)
    {
        $request->validate(['semana' => ['nullable', 'date']], ['date' => 'Escribe una fecha válida.']);

        $referencia = $request->filled('semana') ? Carbon::parse($request->query('semana')) : today();
        $inicio = $referencia->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $fin = $inicio->copy()->addDays(6)->endOfDay();

        $sesiones = SesionClase::query()
            ->with(['clase', 'instructor', 'sucursal'])
            ->withCount([
                'reservaciones as ocupados' => fn ($q) => $q->whereIn('estado', self::OCUPAN_LUGAR),
                'reservaciones as en_espera' => fn ($q) => $q->where('estado', 'lista_espera'),
            ])
            ->when(
                $this->limitadoASucursal($request),
                fn ($q) => $q->where('sucursal_id', $request->user()->sucursal_id)
            )
            ->whereBetween('inicia_en', [$inicio, $fin])
            ->orderBy('inicia_en')
            ->get()
            ->groupBy(fn ($s) => $s->inicia_en->toDateString());

        $dias = collect(range(0, 6))->map(fn ($i) => $inicio->copy()->addDays($i));
        $rol = $request->user()->rol->nombre;

        return view('clases.index', [
            'sesiones' => $sesiones,
            'dias' => $dias,
            'inicio' => $inicio,
            'fin' => $fin,
            'puedeGestionar' => in_array($rol, ['administrador', 'recepcion'], true),
            'esAdmin' => $rol === 'administrador',
        ]);
    }

    public function create(Request $request)
    {
        return view('clases.sesiones.create', $this->datosFormulario($request));
    }

    public function store(Request $request): RedirectResponse
    {
        $esAdmin = $request->user()->rol->nombre === 'administrador';

        $datos = $request->validate([
            'clase_id' => ['required', Rule::exists('clases', 'id')->where('activa', true)],
            'instructor_id' => ['required', Rule::exists('instructores', 'id')->where('activo', true)],
            'sucursal_id' => $esAdmin ? ['required', 'exists:sucursales,id'] : ['nullable'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'cupo_maximo' => ['required', 'integer', 'min:1', 'max:500'],
            'repetir_semanas' => ['nullable', 'integer', 'min:0', 'max:12'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'exists' => 'La opción elegida no está disponible.',
            'date' => 'Escribe una fecha válida.',
            'after_or_equal' => 'La fecha no puede estar en el pasado.',
            'date_format' => 'Escribe una hora válida.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'min' => 'El valor de :attribute es demasiado pequeño.',
            'max' => 'El valor de :attribute es demasiado grande.',
        ], [
            'clase_id' => 'clase',
            'instructor_id' => 'instructor',
            'sucursal_id' => 'sucursal',
            'fecha' => 'fecha',
            'hora' => 'hora',
            'cupo_maximo' => 'cupo',
            'repetir_semanas' => 'repeticiones',
        ]);

        $sucursalId = $esAdmin
            ? (int) $datos['sucursal_id']
            : (int) ($request->user()->sucursal_id ?? Sucursal::value('id'));

        $clase = Clase::findOrFail($datos['clase_id']);
        $instructor = Instructor::findOrFail($datos['instructor_id']);

        if ((int) $instructor->sucursal_id !== $sucursalId) {
            throw ValidationException::withMessages([
                'instructor_id' => 'Ese instructor pertenece a otra sucursal.',
            ]);
        }

        $primera = Carbon::parse($datos['fecha'] . ' ' . $datos['hora']);

        if ($primera->isPast()) {
            throw ValidationException::withMessages(['hora' => 'La hora ya pasó. Elige una hora futura.']);
        }

        $repeticiones = (int) ($datos['repetir_semanas'] ?? 0);
        $fechas = collect(range(0, $repeticiones))->map(fn ($i) => $primera->copy()->addWeeks($i));

        // Se revisa que el instructor no tenga otra clase encimada en ninguna de las fechas
        foreach ($fechas as $inicio) {
            if ($choque = $this->conflicto($instructor->id, $inicio, $clase->duracion_min)) {
                throw ValidationException::withMessages([
                    'instructor_id' => 'El instructor ya tiene "' . $choque->clase->nombre . '" el '
                        . $inicio->format('d/m/Y') . ' a las ' . $choque->inicia_en->format('H:i') . '.',
                ]);
            }
        }

        DB::transaction(function () use ($fechas, $clase, $instructor, $sucursalId, $datos) {
            foreach ($fechas as $inicio) {
                SesionClase::create([
                    'clase_id' => $clase->id,
                    'instructor_id' => $instructor->id,
                    'sucursal_id' => $sucursalId,
                    'inicia_en' => $inicio,
                    'cupo_maximo' => $datos['cupo_maximo'],
                    'cancelada' => false,
                ]);
            }
        });

        $total = $fechas->count();

        return redirect()
            ->route('clases.index', ['semana' => $primera->toDateString()])
            ->with('ok', $total === 1 ? 'Sesión programada.' : "Se programaron {$total} sesiones.");
    }

    public function show(Request $request, SesionClase $sesion)
    {
        $this->restringirSucursalId($request, $sesion->sucursal_id, 'Esta sesión pertenece a otra sucursal.');

        $sesion->load(['clase', 'instructor', 'sucursal']);

        $reservaciones = Reservacion::with('socio')
            ->where('sesion_id', $sesion->id)
            ->orderBy('creada_en')
            ->orderBy('id')
            ->get();

        $confirmados = $reservaciones->whereIn('estado', self::OCUPAN_LUGAR)->values();
        $espera = $reservaciones->where('estado', 'lista_espera')->values();

        $usuario = $request->user();
        $rol = $usuario->rol->nombre;
        $puedeGestionar = in_array($rol, ['administrador', 'recepcion'], true);
        $puedeAsistencia = $puedeGestionar
            || ($rol === 'entrenador' && (int) $sesion->instructor?->usuario_id === (int) $usuario->id);

        // Si quien mira es el socio, se muestra su propia reservación (si tiene)
        $miReservacion = null;
        if ($rol === 'socio') {
            $socioId = Socio::where('usuario_id', $usuario->id)->value('id');
            $miReservacion = $socioId ? $reservaciones->firstWhere('socio_id', $socioId) : null;
        }

        $fin = $sesion->inicia_en->copy()->addMinutes($sesion->clase->duracion_min);

        return view('clases.sesiones.show', compact(
            'sesion', 'confirmados', 'espera', 'fin', 'puedeGestionar', 'puedeAsistencia', 'miReservacion'
        ));
    }

    public function cancelar(Request $request, SesionClase $sesion): RedirectResponse
    {
        $this->restringirSucursalId($request, $sesion->sucursal_id, 'Esta sesión pertenece a otra sucursal.');

        if ($sesion->cancelada) {
            return back()->with('error', 'La sesión ya estaba cancelada.');
        }

        if ($sesion->inicia_en->isPast()) {
            return back()->with('error', 'La sesión ya comenzó y no se puede cancelar.');
        }

        DB::transaction(function () use ($sesion) {
            $sesion->update(['cancelada' => true]);

            Reservacion::where('sesion_id', $sesion->id)
                ->whereIn('estado', ['reservada', 'lista_espera'])
                ->update(['estado' => 'cancelada']);
        });

        return redirect()->route('clases.index', ['semana' => $sesion->inicia_en->toDateString()])
            ->with('ok', 'Sesión cancelada. Se cancelaron también las reservaciones.');
    }

    // ------------------------------------------------------------------

    private function datosFormulario(Request $request): array
    {
        return [
            'clases' => Clase::where('activa', true)->orderBy('nombre')->get(),
            'instructores' => Instructor::with('sucursal')->where('activo', true)->orderBy('apellidos')->orderBy('nombre')->get(),
            'sucursales' => Sucursal::where('activa', true)->orderBy('nombre')->get(),
            'puedeElegirSucursal' => $request->user()->rol->nombre === 'administrador',
            'sucursalUsuario' => $request->user()->sucursal_id,
        ];
    }

    /** Busca otra sesion del instructor que se encime con el horario indicado. */
    private function conflicto(int $instructorId, Carbon $inicio, int $duracionMin): ?SesionClase
    {
        $fin = $inicio->copy()->addMinutes($duracionMin);

        return SesionClase::with('clase')
            ->where('instructor_id', $instructorId)
            ->where('cancelada', false)
            ->whereBetween('inicia_en', [$inicio->copy()->startOfDay(), $inicio->copy()->endOfDay()])
            ->get()
            ->first(function (SesionClase $otra) use ($inicio, $fin) {
                $otraFin = $otra->inicia_en->copy()->addMinutes($otra->clase->duracion_min);

                return $otra->inicia_en < $fin && $inicio < $otraFin;
            });
    }
}
