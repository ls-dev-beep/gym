<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RestringeSucursal;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    use RestringeSucursal;

    public function index(Request $request)
    {
        $productos = Producto::query()
            ->when($this->limitadoASucursal($request), fn ($q) => $q->where('sucursal_id', $request->user()->sucursal_id))
            ->orderBy('nombre')->get();
        return view('inventario.index', compact('productos'));
    }

    public function ajustar(Request $request, Producto $producto): RedirectResponse
    {
        $this->restringirSucursalId($request, $producto->sucursal_id, 'Este producto pertenece a otra sucursal.');
        $datos = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);
        $producto->update(['stock' => $datos['stock']]);
        return back()->with('ok', 'Stock actualizado.');
    }
}
