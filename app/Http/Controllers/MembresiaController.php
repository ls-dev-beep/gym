<?php

namespace App\Http\Controllers;

use App\Models\Membresia;
use App\Models\Pago;
use App\Models\Plan;
use App\Models\Socio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MembresiaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $estado = $request->query('estado', 'vigentes'); // vigentes | por_vencer | vencidas | canceladas | todas
        $hoy = today();
        $usuario = $request->user();

        $membresias = Membresia::query()
            ->with(['socio', 'plan'])
            ->whereHas('socio', function ($s) use ($q, $request, $usuario) {
                if ($this->limitadoASucursal($request)) {
                    $s->where('sucursal_id', $usuario->sucursal_id);
                }
                if ($q !== '') {
                    $s->where(function ($w) use ($q) {
                        $w->where('nombre', 'like', "%{$q}%")
                            ->orWhere('apellidos', 'like', "%{$q}%")
                            ->orWhere('codigo', 'like', "%{$q}%")
                            ->orWhereRaw("CONCAT(nombre, ' ', apellidos) like ?", ["%{$q}%"]);
                    });
                }
            })
            ->when($estado === 'vigentes', fn ($x) => $x->where('estado', 'activa')->whereDate('fecha_fin', '>=', $hoy))
            ->when($estado === 'por_vencer', fn ($x) => $x->where('estado', 'activa')
                ->whereBetween('fecha_fin', [$hoy->toDateString(), $hoy->copy()->addDays(7)->toDateString()]))
            ->when($estado === 'vencidas', fn ($x) => $x->where(function ($y) use ($hoy) {
                $y->where('estado', 'vencida')
                    ->orWhere(fn ($z) => $z->where('estado', 'activa')->whereDate('fecha_fin', '<', $hoy));
            }))
            ->when($estado === 'canceladas', fn ($x) => $x->where('estado', 'cancelada'))
            ->orderBy('fecha_fin', $estado === 'por_vencer' ? 'asc' : 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('membresias.index', compact('membresias', 'q', 'estado'));
    }

    public function create(Request $request, Socio $socio)
    {
        $this->restringirSucursal($request, $socio);

        if (! $socio->activo) {
            return redirect()->route('socios.show', $socio)
                ->with('error', 'El socio está inactivo. Actívalo antes de asignarle una membresía.');
        }

        $planes = Plan::where('activo', true)->orderBy('duracion_dias')->get();

        if ($planes->isEmpty()) {
            return redirect()->route('socios.show', $socio)
                ->with('error', 'No hay planes activos. Un administrador debe crear un plan primero.');
        }

        // Si ya tiene una membresia vigente, la nueva (renovacion) empieza al dia siguiente
        $vigente = $socio->membresias()
            ->where('estado', 'activa')
            ->whereDate('fecha_fin', '>=', today())
            ->orderByDesc('fecha_fin')
            ->first();

        $inicio = $vigente ? $vigente->fecha_fin->copy()->addDay() : today();

        return view('membresias.create', compact('socio', 'planes', 'vigente', 'inicio'));
    }

    public function store(Request $request, Socio $socio): RedirectResponse
    {
        $this->restringirSucursal($request, $socio);

        if (! $socio->activo) {
            return redirect()->route('socios.show', $socio)->with('error', 'El socio está inactivo.');
        }

        $datos = $request->validate([
            'plan_id' => ['required', Rule::exists('planes', 'id')->where('activo', true)],
            'fecha_inicio' => ['required', 'date'],
            'descuento' => ['nullable', 'numeric', 'min:0'],
            'cobro' => ['required', 'in:pagado,pendiente'],
            'metodo' => ['nullable', 'in:efectivo,tarjeta,transferencia,otro'],
            'referencia' => ['nullable', 'string', 'max:100'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'exists' => 'El plan elegido no está disponible.',
            'date' => 'Escribe una fecha válida.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'min' => 'El descuento no puede ser negativo.',
            'in' => 'El valor elegido en :attribute no es válido.',
            'max' => 'El campo :attribute no puede superar :max caracteres.',
        ], [
            'plan_id' => 'plan',
            'fecha_inicio' => 'fecha de inicio',
            'descuento' => 'descuento',
            'cobro' => 'cobro',
            'metodo' => 'método de pago',
            'referencia' => 'referencia',
        ]);

        $plan = Plan::findOrFail($datos['plan_id']);
        $descuento = round((float) ($datos['descuento'] ?? 0), 2);

        if ($descuento > (float) $plan->precio) {
            throw ValidationException::withMessages([
                'descuento' => 'El descuento no puede ser mayor al precio del plan.',
            ]);
        }

        // La membresia cubre 'duracion_dias' dias contando el de inicio
        $inicio = Carbon::parse($datos['fecha_inicio'])->startOfDay();
        $fin = $inicio->copy()->addDays($plan->duracion_dias - 1);

        $traslape = Membresia::where('socio_id', $socio->id)
            ->where('estado', 'activa')
            ->whereDate('fecha_inicio', '<=', $fin)
            ->whereDate('fecha_fin', '>=', $inicio)
            ->exists();

        if ($traslape) {
            throw ValidationException::withMessages([
                'fecha_inicio' => 'El socio ya tiene una membresía activa en esas fechas. Elige una fecha de inicio posterior.',
            ]);
        }

        $precioFinal = round((float) $plan->precio - $descuento, 2);

        DB::transaction(function () use ($request, $socio, $plan, $inicio, $fin, $precioFinal, $datos) {
            $membresia = Membresia::create([
                'socio_id' => $socio->id,
                'plan_id' => $plan->id,
                'fecha_inicio' => $inicio->toDateString(),
                'fecha_fin' => $fin->toDateString(),
                'estado' => 'activa',
                'precio_final' => $precioFinal,
            ]);

            if ($precioFinal > 0) {
                Pago::create([
                    'socio_id' => $socio->id,
                    'membresia_id' => $membresia->id,
                    'usuario_id' => $request->user()->id,
                    'monto' => $precioFinal,
                    'metodo' => $datos['metodo'] ?? 'efectivo',
                    'estado' => $datos['cobro'],
                    'referencia' => $datos['referencia'] ?? null,
                    'pagado_en' => $datos['cobro'] === 'pagado' ? now() : null,
                ]);
            }
        });

        $mensaje = match (true) {
            $precioFinal <= 0 => 'Membresía asignada (sin costo).',
            $datos['cobro'] === 'pagado' => 'Membresía asignada y pago registrado.',
            default => 'Membresía asignada. El pago quedó como pendiente.',
        };

        return redirect()->route('socios.show', $socio)->with('ok', $mensaje);
    }

    public function cancelar(Request $request, Membresia $membresia): RedirectResponse
    {
        $membresia->load('socio');
        $this->restringirSucursal($request, $membresia->socio);

        if ($membresia->estado !== 'activa') {
            return back()->with('error', 'Solo se pueden cancelar membresías activas.');
        }

        $membresia->update(['estado' => 'cancelada']);

        return back()->with('ok', 'Membresía cancelada.');
    }

    // ------------------------------------------------------------------

    private function limitadoASucursal(Request $request): bool
    {
        $u = $request->user();

        return $u->rol->nombre !== 'administrador' && $u->sucursal_id !== null;
    }

    private function restringirSucursal(Request $request, Socio $socio): void
    {
        if ($this->limitadoASucursal($request) && (int) $request->user()->sucursal_id !== (int) $socio->sucursal_id) {
            abort(403, 'Este socio pertenece a otra sucursal.');
        }
    }
}
