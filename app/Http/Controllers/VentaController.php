<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RestringeSucursal;
use App\Models\Producto;
use App\Models\Socio;
use App\Models\Sucursal;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    use RestringeSucursal;

    public function index(Request $request)
    {
        $ventas = Venta::with(['socio', 'sucursal'])
            ->when($this->limitadoASucursal($request), fn ($q) => $q->where('sucursal_id', $request->user()->sucursal_id))
            ->orderByDesc('vendida_en')->get();
        return view('ventas.index', compact('ventas'));
    }

    public function create(Request $request)
    {
        return view('ventas.create', [
            'productos' => Producto::where('activo', true)->where('stock', '>', 0)->orderBy('nombre')->get(),
            'socios' => Socio::where('activo', true)->orderBy('apellidos')->get(),
            'sucursales' => Sucursal::where('activa', true)->orderBy('nombre')->get(),
            'puedeElegirSucursal' => $request->user()->rol->nombre === 'administrador',
            'sucursalUsuario' => $request->user()->sucursal_id,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $esAdmin = $request->user()->rol->nombre === 'administrador';
        $datos = $request->validate([
            'sucursal_id' => $esAdmin ? ['required', 'exists:sucursales,id'] : ['nullable'],
            'socio_id' => ['nullable', 'exists:socios,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'exists:productos,id'],
            'items.*.cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $sucursalId = $esAdmin
            ? (int) $datos['sucursal_id']
            : (int) ($request->user()->sucursal_id ?? Sucursal::value('id'));

        $venta = DB::transaction(function () use ($request, $datos, $sucursalId) {
            $items = collect($datos['items'])->filter(fn ($i) => ! empty($i['producto_id']))->values();
            if ($items->isEmpty()) {
                throw new \RuntimeException('Sin items');
            }

            $total = 0.0;
            $venta = Venta::create([
                'sucursal_id' => $sucursalId,
                'socio_id' => $datos['socio_id'] ?? null,
                'usuario_id' => $request->user()->id,
                'total' => 0,
                'vendida_en' => now(),
            ]);

            foreach ($items as $item) {
                $producto = Producto::whereKey($item['producto_id'])->lockForUpdate()->firstOrFail();
                $cantidad = (int) $item['cantidad'];
                if ($producto->stock < $cantidad) {
                    throw new \RuntimeException("Stock insuficiente de {$producto->nombre}.");
                }
                $precio = (float) $producto->precio;
                $subtotal = $precio * $cantidad;
                $total += $subtotal;

                $producto->decrement('stock', $cantidad);

                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                ]);
            }

            $venta->update(['total' => $total]);
            return $venta;
        });

        return redirect()->route('ventas.show', $venta)->with('ok', 'Venta registrada.');
    }

    public function show(Venta $venta)
    {
        $venta->load(['socio', 'sucursal', 'usuario', 'ventaDetalle.producto']);
        return view('ventas.show', compact('venta'));
    }
}