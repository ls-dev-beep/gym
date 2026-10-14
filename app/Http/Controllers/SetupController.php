<?php
namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Sucursal;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SetupController extends Controller
{
    public function show()
    {
        if (Usuario::exists()) {
            return redirect()->route('login');
        }
        return view('setup.index');
    }

    public function store(Request $request): RedirectResponse
    {
        if (Usuario::exists()) {
            return redirect()->route('login');
        }

        $datos = $request->validate([
            'sucursal' => ['required', 'string', 'max:100'],
            'nombre' => ['required', 'string', 'max:60'],
            'apellidos' => ['nullable', 'string', 'max:60'],
            'correo' => ['required', 'email', 'max:120', 'unique:usuarios,correo'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        DB::transaction(function () use ($datos) {
            DB::table('roles')->insertOrIgnore([
                ['nombre' => 'administrador'], ['nombre' => 'recepcion'], ['nombre' => 'entrenador'],
                ['nombre' => 'socio'], ['nombre' => 'quiosco'],
            ]);
            $sucursal = Sucursal::create(['nombre' => $datos['sucursal'], 'activa' => true]);
            $rol = Rol::where('nombre', 'administrador')->first();
            Usuario::create([
                'sucursal_id' => $sucursal->id,
                'rol_id' => $rol->id,
                'nombre' => $datos['nombre'],
                'apellidos' => $datos['apellidos'] ?? '',
                'correo' => $datos['correo'],
                'password' => Hash::make($datos['password']),
                'activo' => true,
            ]);
        });

        return redirect()->route('login')->with('ok', 'Configuracion inicial completada. Inicia sesion.');
    }
}
