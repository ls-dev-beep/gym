<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RestringeSucursal;
use App\Models\Activo;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActivoController extends Controller
{
    use RestringeSucursal;

    public function index(Request $request)
    {
        $activos = Activo::with('sucursal')
            ->when($this->limitadoASucursal($request), fn ($q) => $q->where('sucursal_id', $request->user()->sucursal_id))
            ->orderBy('nombre')->get();
        return view('activos.index', compact('activos'));
    }

    public function create(Request $request)
    {
        return view('activos.create', [
            'activo' => new Activo(['estado' => 'operativo']),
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
            'tipo' => ['nullable', 'string', 'max:50'],
            'codigo' => ['nullable', 'string', 'max:40', 'unique:activos,codigo'],
            'estado' => ['required', 'in:operativo,mantenimiento,baja'],
            'fecha_adquisicion' => ['nullable', 'date'],
            'costo' => ['nullable', 'numeric', 'min:0'],
            'notas' => ['nullable', 'string'],
            'sucursal_id' => $esAdmin ? ['required', 'exists:sucursales,id'] : ['nullable'],
        ], ['required' => 'El campo :attribute es obligatorio.'], [
            'nombre' => 'nombre',
            'tipo' => 'tipo',
            'codigo' => 'codigo',
            'estado' => 'estado',
            'fecha_adquisicion' => 'fecha adquisicion',
            'costo' => 'costo',
            'notas' => 'notas',
            'sucursal_id' => 'sucursal',
        ]);
        $datos['sucursal_id'] = $esAdmin
            ? (int) $datos['sucursal_id']
            : (int) ($request->user()->sucursal_id ?? Sucursal::value('id'));
        Activo::create($datos);
        return redirect()->route('activos.index')->with('ok', 'Activo creado.');
    }
}
