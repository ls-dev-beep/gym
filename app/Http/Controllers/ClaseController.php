<?php

namespace App\Http\Controllers;

use App\Models\Clase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClaseController extends Controller
{
    public function index()
    {
        $clases = Clase::withCount('sesionesClase')
            ->orderByDesc('activa')
            ->orderBy('nombre')
            ->get();

        return view('clases.tipos.index', compact('clases'));
    }

    public function create()
    {
        return view('clases.tipos.create', ['clase' => new Clase(['activa' => true, 'duracion_min' => 60])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Clase::create($this->validar($request));

        return redirect()->route('clases.tipos.index')->with('ok', 'Tipo de clase creado.');
    }

    public function edit(Clase $clase)
    {
        return view('clases.tipos.edit', compact('clase'));
    }

    public function update(Request $request, Clase $clase): RedirectResponse
    {
        $clase->update($this->validar($request));

        return redirect()->route('clases.tipos.index')->with('ok', 'Tipo de clase actualizado.');
    }

    public function cambiarEstado(Clase $clase): RedirectResponse
    {
        $clase->update(['activa' => ! $clase->activa]);

        return back()->with('ok', $clase->activa ? 'Tipo de clase activado.' : 'Tipo de clase desactivado: ya no se podrá programar.');
    }

    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:80'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'duracion_min' => ['required', 'integer', 'min:5', 'max:300'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El valor de :attribute es demasiado grande.',
            'min' => 'El valor de :attribute es demasiado pequeño.',
            'integer' => 'El campo :attribute debe ser un número entero.',
        ], [
            'nombre' => 'nombre',
            'descripcion' => 'descripción',
            'duracion_min' => 'duración',
        ]);

        $datos['activa'] = $request->boolean('activa');

        return $datos;
    }
}
