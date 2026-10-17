<?php
namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Rutina;
use App\Models\Socio;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function index(Request $request)
    {
        $socio = Socio::where('usuario_id', $request->user()->id)->first();
        if (! $socio) {
            return view('portal.sin_perfil');
        }

        $membresia = $socio->membresias()
            ->where('estado', 'activa')
            ->whereDate('fecha_fin', '>=', today())
            ->orderByDesc('fecha_fin')
            ->first();

        $pagos = Pago::with(['membresia.plan'])
            ->where('socio_id', $socio->id)
            ->orderByDesc('pagado_en')
            ->limit(8)
            ->get();

        $rutina = Rutina::where('socio_id', $socio->id)
            ->where('activa', true)
            ->orderByDesc('fecha_inicio')
            ->first();

        return view('portal.index', compact('socio', 'membresia', 'pagos', 'rutina'));
    }
}
