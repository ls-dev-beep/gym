<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RestringeSucursal;
use App\Models\Pago;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PagoController extends Controller
{
    use RestringeSucursal;

    private const METODOS = ['efectivo', 'tarjeta', 'transferencia', 'otro'];
    private const ESTADOS = ['pagado', 'pendiente', 'cancelado', 'reembolsado'];

    public function index(Request $request)
    {
        $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date'],
        ], ['date' => 'Escribe una fecha válida.']);

        [$base, $filtros] = $this->consulta($request);

        $cobrado = (clone $base)->where('estado', 'pagado')->sum('monto');
        $pendiente = (clone $base)->where('estado', 'pendiente')->sum('monto');

        $pagos = (clone $base)
            ->with(['socio', 'membresia.plan'])
            ->orderByDesc('pagado_en')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('pagos.index', compact('pagos', 'filtros', 'cobrado', 'pendiente'));
    }

    public function corte(Request $request)
    {
        $request->validate(['fecha' => ['nullable', 'date']], ['date' => 'Escribe una fecha válida.']);

        $fecha = $request->filled('fecha') ? Carbon::parse($request->query('fecha')) : today();

        $base = Pago::query()
            ->where('estado', 'pagado')
            ->whereDate('pagado_en', $fecha)
            ->whereHas('socio', function ($s) use ($request) {
                if ($this->limitadoASucursal($request)) {
                    $s->where('sucursal_id', $request->user()->sucursal_id);
                }
            });

        $porMetodo = (clone $base)
            ->select('metodo', DB::raw('COUNT(*) as cantidad'), DB::raw('SUM(monto) as total'))
            ->groupBy('metodo')
            ->get()
            ->keyBy('metodo');

        $porCajero = (clone $base)
            ->select('usuario_id', DB::raw('COUNT(*) as cantidad'), DB::raw('SUM(monto) as total'))
            ->groupBy('usuario_id')
            ->with('usuario')
            ->get();

        $total = (clone $base)->sum('monto');
        $cantidad = (clone $base)->count();

        $movimientos = (clone $base)
            ->with(['socio', 'membresia.plan', 'usuario'])
            ->orderBy('pagado_en')
            ->get();

        return view('pagos.corte', compact('fecha', 'porMetodo', 'porCajero', 'total', 'cantidad', 'movimientos'));
    }

    public function show(Request $request, Pago $pago)
    {
        $pago->load(['socio', 'membresia.plan', 'usuario']);
        $this->restringirSucursal($request, $pago->socio);

        return view('pagos.show', compact('pago'));
    }

    public function recibo(Request $request, Pago $pago)
    {
        $pago->load(['socio', 'membresia.plan', 'usuario']);
        $this->restringirSucursal($request, $pago->socio);

        if ($pago->estado !== 'pagado') {
            return redirect()->route('pagos.show', $pago)->with('error', 'Solo los pagos cobrados tienen recibo.');
        }

        return view('pagos.recibo', compact('pago'));
    }

    public function cobrar(Request $request, Pago $pago): RedirectResponse
    {
        $pago->load('socio');
        $this->restringirSucursal($request, $pago->socio);

        if ($pago->estado !== 'pendiente') {
            return back()->with('error', 'Este pago no está pendiente.');
        }

        $datos = $request->validate([
            'metodo' => ['required', 'in:' . implode(',', self::METODOS)],
            'referencia' => ['nullable', 'string', 'max:100'],
        ], [
            'required' => 'Elige el método de pago.',
            'in' => 'El método de pago no es válido.',
            'max' => 'La referencia no puede superar :max caracteres.',
        ]);

        $pago->update([
            'estado' => 'pagado',
            'metodo' => $datos['metodo'],
            'referencia' => $datos['referencia'] ?? $pago->referencia,
            'pagado_en' => now(),
            'usuario_id' => $request->user()->id,
        ]);

        return redirect()->route('pagos.show', $pago)->with('ok', 'Cobro registrado.');
    }

    public function cancelar(Request $request, Pago $pago): RedirectResponse
    {
        $pago->load('socio');
        $this->restringirSucursal($request, $pago->socio);

        if ($pago->estado !== 'pendiente') {
            return back()->with('error', 'Solo se pueden cancelar adeudos pendientes.');
        }

        $pago->update(['estado' => 'cancelado']);

        return redirect()->route('pagos.show', $pago)->with('ok', 'Adeudo cancelado.');
    }

    public function reembolsar(Request $request, Pago $pago): RedirectResponse
    {
        if ($pago->estado !== 'pagado') {
            return back()->with('error', 'Solo se pueden reembolsar pagos cobrados.');
        }

        $datos = $request->validate([
            'motivo' => ['required', 'string', 'max:150'],
        ], [
            'required' => 'Escribe el motivo del reembolso.',
            'max' => 'El motivo no puede superar :max caracteres.',
        ]);

        $nota = trim(($pago->notas ? $pago->notas . ' | ' : '') . 'Reembolso: ' . $datos['motivo']);

        $pago->update([
            'estado' => 'reembolsado',
            'notas' => Str::limit($nota, 255, ''),
        ]);

        return redirect()->route('pagos.show', $pago)
            ->with('ok', 'Pago marcado como reembolsado. La membresía asociada no se modifica; cancélala por separado si corresponde.');
    }

    // ------------------------------------------------------------------

    /** Construye la consulta base con los filtros del listado. */
    private function consulta(Request $request): array
    {
        $f = [
            'q' => trim((string) $request->query('q', '')),
            'estado' => (string) $request->query('estado', 'todos'),
            'metodo' => (string) $request->query('metodo', ''),
            'desde' => $request->query('desde'),
            'hasta' => $request->query('hasta'),
        ];

        $query = Pago::query()
            ->whereHas('socio', function ($s) use ($f, $request) {
                if ($this->limitadoASucursal($request)) {
                    $s->where('sucursal_id', $request->user()->sucursal_id);
                }
                if ($f['q'] !== '') {
                    $s->where(function ($w) use ($f) {
                        $w->where('nombre', 'like', "%{$f['q']}%")
                            ->orWhere('apellidos', 'like', "%{$f['q']}%")
                            ->orWhere('codigo', 'like', "%{$f['q']}%")
                            ->orWhereRaw("CONCAT(nombre, ' ', apellidos) like ?", ["%{$f['q']}%"]);
                    });
                }
            })
            ->when(in_array($f['estado'], self::ESTADOS, true), fn ($x) => $x->where('estado', $f['estado']))
            ->when(in_array($f['metodo'], self::METODOS, true), fn ($x) => $x->where('metodo', $f['metodo']))
            ->when($f['desde'], fn ($x, $d) => $x->whereDate('pagado_en', '>=', $d))
            ->when($f['hasta'], fn ($x, $h) => $x->whereDate('pagado_en', '<=', $h));

        return [$query, $f];
    }
}
