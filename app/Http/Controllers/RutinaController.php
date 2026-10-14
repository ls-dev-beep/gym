<?php
namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\Rutina;
use App\Models\Socio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RutinaController extends Controller
{
    public function index()
    {
        $rutinas = Rutina::with(['socio', 'instructor'])->orderByDesc('fecha_inicio')->get();
        return view('rutinas.index', compact('rutinas'));
    }

    public function create()
    {
        return view('rutinas.create', [
            'rutina' => new Rutina(['activa' => true, 'fecha_inicio' => now()->toDateString()]),
            'socios' => Socio::where('activo', true)->orderBy('apellidos')->get(),
            'instructores' => Instructor::where('activo', true)->orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'socio_id' => ['required', 'exists:socios,id'],
            'instructor_id' => ['nullable', 'exists:instructores,id'],
            'nombre' => ['required', 'string', 'max:100'],
            'objetivo' => ['nullable', 'string', 'max:100'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'activa' => ['nullable', 'boolean'],
        ], ['required' => 'El campo :attribute es obligatorio.'], [
            'socio_id' => 'socio',
            'instructor_id' => 'instructor',
            'nombre' => 'nombre',
            'objetivo' => 'objetivo',
            'fecha_inicio' => 'fecha inicio',
            'fecha_fin' => 'fecha fin',
        ]);
        $datos['activa'] = $request->boolean('activa', true);
        Rutina::create($datos);
        return redirect()->route('rutinas.index')->with('ok', 'Rutina creada.');
    }
}
