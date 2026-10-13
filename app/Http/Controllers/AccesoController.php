<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RestringeSucursal;
use App\Models\Asistencia;
use App\Models\Socio;
use App\Services\AccesoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AccesoController extends Controller
{
    use RestringeSucursal;

    public function index(Request $request)
    {
        $base = Asistencia::query()
            ->whereDate('entrada_en', today())
            ->when(
                $this->limitadoASucursal($request),
                fn ($q) => $q->where('sucursal_id', $request->user()->sucursal_id)
            );

        $permitidos = (clone $base)->where('permitido', true)->count();
        $denegados = (clone $base)->where('permitido', false)->count();

        $recientes = (clone $base)
            ->with('socio')
            ->latest('entrada_en')
            ->limit(15)
            ->get();

        $resultado = session('resultado');
        $socioResultado = $resultado ? Socio::find($resultado['socio_id'] ?? null) : null;

        return view('acceso.index', compact('permitidos', 'denegados', 'recientes', 'resultado', 'socioResultado'));
    }

    public function registrar(Request $request, AccesoService $servicio): RedirectResponse
    {
        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:50'],
        ], [
            'required' => 'Escribe o escanea un código.',
            'max' => 'El código es demasiado largo.',
        ]);

        $codigo = Str::upper(trim($datos['codigo']));
        $socio = Socio::where('codigo', $codigo)->first();

        if (! $socio) {
            return redirect()->route('acceso.index')
                ->with('resultado', ['no_encontrado' => true, 'codigo' => $codigo]);
        }

        $resultado = $servicio->registrar($socio, $request->user(), 'qr');

        return redirect()->route('acceso.index')->with('resultado', $resultado);
    }

    /** Entrada registrada a mano desde la ficha del socio (sin credencial). */
    public function manual(Request $request, Socio $socio, AccesoService $servicio): RedirectResponse
    {
        $resultado = $servicio->registrar($socio, $request->user(), 'manual');

        return redirect()->route('acceso.index')->with('resultado', $resultado);
    }
}
