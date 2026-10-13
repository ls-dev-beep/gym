<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $planes = Plan::withCount('membresias')
            ->orderByDesc('activo')
            ->orderBy('duracion_dias')
            ->get();

        return view('planes.index', compact('planes'));
    }

    public function create()
    {
        return view('planes.create', ['plan' => new Plan(['activo' => true, 'max_congelamientos' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        Plan::create($datos);

        return redirect()->route('planes.index')->with('ok', 'Plan creado correctamente.');
    }

    public function edit(Plan $plan)
    {
        return view('planes.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $plan->update($this->validar($request));

        return redirect()->route('planes.index')->with('ok', 'Plan actualizado.');
    }

    public function cambiarEstado(Plan $plan): RedirectResponse
    {
        $plan->update(['activo' => ! $plan->activo]);

        return back()->with('ok', $plan->activo ? 'Plan activado.' : 'Plan desactivado: ya no se podrá asignar a nuevos socios.');
    }

    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:80'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'duracion_dias' => ['required', 'integer', 'min:1', 'max:3650'],
            'precio' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'max_congelamientos' => ['nullable', 'integer', 'min:0', 'max:10'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El valor de :attribute es demasiado grande.',
            'min' => 'El valor de :attribute es demasiado pequeño.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'numeric' => 'El campo :attribute debe ser un número.',
        ], [
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'duracion_dias' => 'duración',
            'precio' => 'precio',
            'max_congelamientos' => 'congelamientos permitidos',
        ]);

        $datos['max_congelamientos'] = $datos['max_congelamientos'] ?? 0;
        $datos['activo'] = $request->boolean('activo');

        return $datos;
    }
}
