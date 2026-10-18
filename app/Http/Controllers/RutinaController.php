<?php
namespace App\Http\Controllers;

use App\Models\Ejercicio;
use App\Models\Instructor;
use App\Models\Rutina;
use App\Models\RutinaEjercicio;
use App\Models\Socio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RutinaController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();
        $esStaff = in_array($usuario->rol->nombre, ['administrador', 'entrenador'], true);

        $consulta = Rutina::with(['socio', 'instructor'])->orderByDesc('fecha_inicio');

        if (! $esStaff) {
            // El socio solo observa: ve las rutinas generales y las suyas
            $socioId = Socio::where('usuario_id', $usuario->id)->value('id');
            $consulta->where(function ($q) use ($socioId) {
                $q->whereNull('socio_id');
                if ($socioId) {
                    $q->orWhere('socio_id', $socioId);
                }
            });
        }

        return view('rutinas.index', [
            'rutinas' => $consulta->get(),
            'puedeCrear' => $esStaff,
        ]);
    }

    public function show(Request $request, Rutina $rutina)
    {
        $usuario = $request->user();
        $esStaff = in_array($usuario->rol->nombre, ['administrador', 'entrenador'], true);

        if (! $esStaff) {
            // Un socio solo puede ver rutinas generales o las suyas
            $socioId = Socio::where('usuario_id', $usuario->id)->value('id');

            if ($rutina->socio_id !== null && (int) $rutina->socio_id !== (int) $socioId) {
                abort(403, 'Esta rutina pertenece a otro socio.');
            }
        }

        $rutina->load([
            'socio',
            'instructor',
            'rutinaEjercicios' => fn ($q) => $q->orderBy('orden'),
            'rutinaEjercicios.ejercicio',
        ]);

        return view('rutinas.show', compact('rutina'));
    }

    public function create()
    {
        return view('rutinas.create', [
            'rutina' => new Rutina(['activa' => true, 'fecha_inicio' => now()->toDateString()]),
            'instructores' => Instructor::where('activo', true)->orderBy('apellidos')->get(),
            'ejercicios' => Ejercicio::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'socio_id' => ['nullable', 'exists:socios,id'],
            'instructor_id' => ['nullable', 'exists:instructores,id'],
            'nombre' => ['required', 'string', 'max:100'],
            'objetivo' => ['nullable', 'string', 'max:100'],
            'contenido' => ['nullable', 'string'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'activa' => ['nullable', 'boolean'],
            'ejercicios' => ['nullable', 'array'],
            'ejercicios.*.ejercicio_id' => ['required', 'exists:ejercicios,id'],
            'ejercicios.*.series' => ['nullable', 'integer', 'min:1', 'max:255'],
            'ejercicios.*.repeticiones' => ['nullable', 'string', 'max:20'],
            'ejercicios.*.descanso_seg' => ['nullable', 'integer', 'min:0'],
        ], ['required' => 'El campo :attribute es obligatorio.'], [
            'instructor_id' => 'instructor',
            'nombre' => 'nombre',
            'objetivo' => 'objetivo',
            'fecha_inicio' => 'fecha inicio',
            'fecha_fin' => 'fecha fin',
        ]);

        $datos['activa'] = $request->boolean('activa');
        $ejercicios = $datos['ejercicios'] ?? [];
        unset($datos['ejercicios']);

        // La rutina y sus ejercicios se registran juntos: si algo falla, no se guarda nada
        DB::transaction(function () use ($datos, $ejercicios) {
            $rutina = Rutina::create($datos);

            // Los campos vacios se guardan como NULL (series, repeticiones, descanso)
            $limpio = fn ($v) => ($v === '' || $v === null) ? null : $v;

            foreach ($ejercicios as $i => $ej) {
                RutinaEjercicio::create([
                    'rutina_id' => $rutina->id,
                    'ejercicio_id' => $ej['ejercicio_id'],
                    'dia' => 1,
                    'series' => $limpio($ej['series'] ?? null),
                    'repeticiones' => $limpio($ej['repeticiones'] ?? null),
                    'descanso_seg' => $limpio($ej['descanso_seg'] ?? null),
                    'orden' => $i + 1,
                ]);
            }
        });

        return redirect()->route('rutinas.index')->with('ok', 'Rutina creada.');
    }
}
