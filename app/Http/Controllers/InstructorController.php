<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\Sucursal;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstructorController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $estado = (string) $request->query('estado', 'activos');

        $instructores = Instructor::query()
            ->with(['sucursal', 'usuario'])
            ->when($q !== '', function ($x) use ($q) {
                $x->where(function ($w) use ($q) {
                    $w->where('nombre', 'like', "%{$q}%")
                        ->orWhere('apellidos', 'like', "%{$q}%")
                        ->orWhere('especialidad', 'like', "%{$q}%")
                        ->orWhereRaw("CONCAT(nombre, ' ', apellidos) like ?", ["%{$q}%"]);
                });
            })
            ->when($estado === 'activos', fn ($x) => $x->where('activo', true))
            ->when($estado === 'inactivos', fn ($x) => $x->where('activo', false))
            ->orderBy('apellidos')
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('instructores.index', compact('instructores', 'q', 'estado'));
    }

    public function create()
    {
        return view('instructores.create', $this->datosFormulario(new Instructor(['activo' => true])));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request, null);
        Instructor::create($datos);

        return redirect()->route('instructores.index')->with('ok', 'Instructor registrado.');
    }

    public function edit(Instructor $instructor)
    {
        return view('instructores.edit', $this->datosFormulario($instructor));
    }

    public function update(Request $request, Instructor $instructor): RedirectResponse
    {
        $instructor->update($this->validar($request, $instructor));

        return redirect()->route('instructores.index')->with('ok', 'Instructor actualizado.');
    }

    public function cambiarEstado(Instructor $instructor): RedirectResponse
    {
        $instructor->update(['activo' => ! $instructor->activo]);

        return back()->with('ok', $instructor->activo ? 'Instructor activado.' : 'Instructor desactivado.');
    }

    // ------------------------------------------------------------------

    private function datosFormulario(Instructor $instructor): array
    {
        // Cuentas con rol entrenador que aun no estan vinculadas a otro instructor
        $cuentas = Usuario::query()
            ->whereHas('rol', fn ($r) => $r->where('nombre', 'entrenador'))
            ->where(function ($q) use ($instructor) {
                $q->whereDoesntHave('instructores');
                if ($instructor->usuario_id) {
                    $q->orWhere('id', $instructor->usuario_id);
                }
            })
            ->orderBy('correo')
            ->get();

        return [
            'instructor' => $instructor,
            'sucursales' => Sucursal::where('activa', true)->orderBy('nombre')->get(),
            'cuentas' => $cuentas,
        ];
    }

    private function validar(Request $request, ?Instructor $instructor): array
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'especialidad' => ['nullable', 'string', 'max:100'],
            'sucursal_id' => ['required', 'exists:sucursales,id'],
            'usuario_id' => [
                'nullable',
                Rule::exists('usuarios', 'id'),
                Rule::unique('instructores', 'usuario_id')->ignore($instructor?->id),
            ],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute es demasiado largo.',
            'exists' => 'La opción elegida no existe.',
            'unique' => 'Esa cuenta ya está vinculada a otro instructor.',
        ], [
            'nombre' => 'nombre',
            'apellidos' => 'apellidos',
            'telefono' => 'teléfono',
            'especialidad' => 'especialidad',
            'sucursal_id' => 'sucursal',
            'usuario_id' => 'cuenta de acceso',
        ]);

        $datos['activo'] = $request->boolean('activo');

        return $datos;
    }
}
