<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Membresia;
use App\Models\Pago;
use App\Models\Socio;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        // La cuenta de quiosco solo usa la pantalla de entrada
        if ($request->user()->rol->nombre === 'quiosco') {
            return redirect()->route('quiosco.index');
        }

        $stats = null;
        $accesos = collect();

        // Los socios no ven estadísticas del gimnasio
        if ($request->user()->rol->nombre !== 'socio') {
            $hoy = today();

            $stats = [
                'socios' => Socio::where('activo', true)->count(),
                'ingresos' => Pago::where('estado', 'pagado')->whereDate('pagado_en', $hoy)->sum('monto'),
                'asistencias' => Asistencia::where('permitido', true)->whereDate('entrada_en', $hoy)->count(),
                'por_vencer' => Membresia::where('estado', 'activa')
                    ->whereBetween('fecha_fin', [$hoy, $hoy->copy()->addDays(7)])
                    ->count(),
            ];

            $accesos = Asistencia::with(['socio', 'membresia.plan'])
                ->latest('entrada_en')
                ->limit(5)
                ->get();
        }

        return view('dashboard', compact('stats', 'accesos'));
    }
}
