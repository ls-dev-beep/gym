<?php
namespace App\Http\Controllers;

use App\Models\LandingImagen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingImagenController extends Controller
{
    public function index()
    {
        $imagenes = LandingImagen::orderBy('seccion')->orderBy('orden')->orderBy('id')->get();
        return view('landing_imagenes.index', compact('imagenes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'seccion' => ['required', 'in:carrusel,galeria'],
            'titulo' => ['nullable', 'string', 'max:100'],
            'orden' => ['nullable', 'integer', 'min:0'],
            'imagen' => ['required'],
            'imagen.*' => ['image', 'max:4096'],
        ], ['required' => 'El campo :attribute es obligatorio.'], [
            'seccion' => 'seccion',
            'titulo' => 'titulo',
            'orden' => 'orden',
            'imagen' => 'imagen',
        ]);

        $files = is_array($request->file('imagen')) ? $request->file('imagen') : [$request->file('imagen')];
        foreach ($files as $file) {
            $path = $file->store('landing', 'public');
            LandingImagen::create([
                'seccion' => $datos['seccion'],
                'titulo' => $datos['titulo'] ?? null,
                'orden' => $datos['orden'] ?? 0,
                'path' => $path,
                'activo' => true,
            ]);
        }

        return back()->with('ok', count($files) . ' imagen(es) agregada(s).');
    }

    public function update(Request $request, LandingImagen $imagen): RedirectResponse
    {
        $datos = $request->validate([
            'seccion' => ['required', 'in:carrusel,galeria'],
            'titulo' => ['nullable', 'string', 'max:100'],
            'orden' => ['nullable', 'integer', 'min:0'],
            'activo' => ['nullable', 'boolean'],
        ]);
        $imagen->update([
            'seccion' => $datos['seccion'],
            'titulo' => $datos['titulo'] ?? null,
            'orden' => $datos['orden'] ?? 0,
            'activo' => $request->boolean('activo', true),
        ]);
        return back()->with('ok', 'Imagen actualizada.');
    }

    public function destroy(LandingImagen $imagen): RedirectResponse
    {
        Storage::disk('public')->delete($imagen->path);
        $imagen->delete();
        return back()->with('ok', 'Imagen eliminada.');
    }
}
