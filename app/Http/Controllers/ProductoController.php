<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RestringeSucursal;
use App\Models\Producto;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    use RestringeSucursal;

    public function index(Request $request)
    {
        $productos = Producto::query()
            ->when($this->limitadoASucursal($request), fn ($q) => $q->where('sucursal_id', $request->user()->sucursal_id))
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->get();

        return view('productos.index', compact('productos'));
    }

    public function create(Request $request)
    {
        return view('productos.create', [
            'producto' => new Producto(['activo' => true, 'stock' => 0, 'stock_minimo' => 0]),
            'sucursales' => Sucursal::where('activa', true)->orderBy('nombre')->get(),
            'puedeElegirSucursal' => $request->user()->rol->nombre === 'administrador',
            'sucursalUsuario' => $request->user()->sucursal_id,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $esAdmin = $request->user()->rol->nombre === 'administrador';
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'sku' => ['nullable', 'string', 'max:40', 'unique:productos,sku'],
            'precio' => ['required', 'numeric', 'min:0'],
            'costo' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'sucursal_id' => $esAdmin ? ['required', 'exists:sucursales,id'] : ['nullable'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'numeric' => 'El campo :attribute debe ser numerico.',
            'integer' => 'El campo :attribute debe ser entero.',
            'min' => 'El valor de :attribute es demasiado pequeno.',
            'unique' => 'Ese SKU ya existe.',
        ], [
            'nombre' => 'nombre',
            'sku' => 'SKU',
            'precio' => 'precio',
            'costo' => 'costo',
            'stock' => 'stock',
            'stock_minimo' => 'stock minimo',
            'sucursal_id' => 'sucursal',
        ]);

        $datos['sucursal_id'] = $esAdmin
            ? (int) $datos['sucursal_id']
            : (int) ($request->user()->sucursal_id ?? Sucursal::value('id'));
        $datos['activo'] = $request->boolean('activo');

        Producto::create($datos);

        return redirect()->route('productos.index')->with('ok', 'Producto creado.');
    }

    public function edit(Producto $producto): \Illuminate\Contracts\View\View
    {
        return view('productos.edit', [
            'producto' => $producto,
            'sucursales' => Sucursal::where('activa', true)->orderBy('nombre')->get(),
            'puedeElegirSucursal' => auth()->user()->rol->nombre === 'administrador',
        ]);
    }

    public function update(Request $request, Producto $producto): RedirectResponse
    {
        $esAdmin = $request->user()->rol->nombre === 'administrador';
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'sku' => ['nullable', 'string', 'max:40', 'unique:productos,sku,' . $producto->id],
            'precio' => ['required', 'numeric', 'min:0'],
            'costo' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'sucursal_id' => $esAdmin ? ['required', 'exists:sucursales,id'] : ['nullable'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'numeric' => 'El campo :attribute debe ser numerico.',
            'integer' => 'El campo :attribute debe ser entero.',
            'min' => 'El valor de :attribute es demasiado pequeno.',
            'unique' => 'Ese SKU ya existe.',
        ], [
            'nombre' => 'nombre',
            'sku' => 'SKU',
            'precio' => 'precio',
            'costo' => 'costo',
            'stock' => 'stock',
            'stock_minimo' => 'stock minimo',
            'sucursal_id' => 'sucursal',
        ]);

        if ($esAdmin) {
            $producto->sucursal_id = (int) $datos['sucursal_id'];
        }
        $producto->fill([
            'nombre' => $datos['nombre'],
            'sku' => $datos['sku'],
            'precio' => $datos['precio'],
            'costo' => $datos['costo'],
            'stock' => $datos['stock'],
            'stock_minimo' => $datos['stock_minimo'],
            'activo' => $request->boolean('activo'),
        ]);
        $producto->save();

        return redirect()->route('productos.index')->with('ok', 'Producto actualizado.');
    }

    public function cambiarEstado(Producto $producto): RedirectResponse
    {
        $producto->update(['activo' => ! $producto->activo]);
        return back()->with('ok', $producto->activo ? 'Producto activado.' : 'Producto desactivado.');
    }
}