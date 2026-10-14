<?php
namespace App\Http\Controllers;

use App\Models\Socio;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        $stats = [
            'socios_activos' => Socio::where('activo', true)->count(),
            'ventas_mes' => Venta::whereMonth('vendida_en', now()->month)->whereYear('vendida_en', now()->year)->count(),
            'ingresos_mes' => Venta::whereMonth('vendida_en', now()->month)->whereYear('vendida_en', now()->year)->sum('total'),
            'top_productos' => DB::table('venta_detalle')
                ->join('productos', 'productos.id', '=', 'venta_detalle.producto_id')
                ->select('productos.nombre', DB::raw('SUM(venta_detalle.cantidad) as total'))
                ->groupBy('productos.nombre')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
        ];
        return view('reportes.index', compact('stats'));
    }
}
