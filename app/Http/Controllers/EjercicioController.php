<?php
namespace App\Http\Controllers;

use App\Models\Ejercicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EjercicioController extends Controller
{
    public function index()
    {
        $ejercicios = Ejercicio::orderBy('grupo_muscular')->orderBy('nombre')->get();
        return view('ejercicios.index', compact('ejercicios'));
    }

    public function create()
    {
        return view('ejercicios.create', ['ejercicio' => new Ejercicio()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'grupo_muscular' => ['nullable', 'string', 'max:50'],
            'descripcion' => ['nullable', 'string'],
        ], ['required' => 'El campo :attribute es obligatorio.'], [
            'nombre' => 'nombre',
            'grupo_muscular' => 'grupo muscular',
            'descripcion' => 'descripcion',
        ]);
        Ejercicio::create($datos);
        return redirect()->route('ejercicios.index')->with('ok', 'Ejercicio creado.');
    }

    public function edit(Ejercicio $ejercicio)
    {
        return view('ejercicios.edit', compact('ejercicio'));
    }

    public function update(Request $request, Ejercicio $ejercicio): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'grupo_muscular' => ['nullable', 'string', 'max:50'],
            'descripcion' => ['nullable', 'string'],
        ], ['required' => 'El campo :attribute es obligatorio.'], [
            'nombre' => 'nombre',
            'grupo_muscular' => 'grupo muscular',
            'descripcion' => 'descripcion',
        ]);
        $ejercicio->update($datos);
        return redirect()->route('ejercicios.index')->with('ok', 'Ejercicio actualizado.');
    }

    public function destroy(Ejercicio $ejercicio): RedirectResponse
    {
        $ejercicio->delete();
        return redirect()->route('ejercicios.index')->with('ok', 'Ejercicio eliminado.');
    }
}
