<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Rol;
use App\Models\Sucursal;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UsuarioController extends Controller
{
    /** Roles que se pueden asignar desde esta pantalla. */
    private const ROLES_ASIGNABLES = ['administrador', 'recepcion', 'entrenador', 'quiosco'];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $rolId = $request->query('rol');
        $estado = (string) $request->query('estado', 'activos'); // activos | inactivos | todos

        $usuarios = Usuario::query()
            ->with(['rol', 'sucursal'])
            ->when($q !== '', fn ($x) => $x->where('correo', 'like', "%{$q}%"))
            ->when($rolId, fn ($x, $r) => $x->where('rol_id', $r))
            ->when($estado === 'activos', fn ($x) => $x->where('activo', true))
            ->when($estado === 'inactivos', fn ($x) => $x->where('activo', false))
            ->orderBy('correo')
            ->paginate(15)
            ->withQueryString();

        return view('usuarios.index', [
            'usuarios' => $usuarios,
            'roles' => Rol::orderBy('id')->get(),
            'q' => $q,
            'rolId' => $rolId,
            'estado' => $estado,
        ]);
    }

    public function create()
    {
        return view('usuarios.create', $this->datosFormulario(new Usuario(['activo' => true])));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate(
            $this->reglas(null, false),
            $this->mensajes(),
            $this->atributos()
        );

        $this->exigirSucursalSiHaceFalta($datos);

        $rol = Rol::find($datos['rol_id']);
        $usuario = Usuario::create([
            'rol_id' => $datos['rol_id'],
            'sucursal_id' => $datos['sucursal_id'] ?? null,
            'correo' => $datos['correo'],
            'password_hash' => Hash::make($datos['password']),
            'debe_cambiar_password' => $rol?->nombre === 'socio',
            'activo' => $request->boolean('activo'),
        ]);

        $this->bitacora($request, 'USUARIO_CREADO', $usuario, [
            'correo' => $usuario->correo,
            'rol_id' => $usuario->rol_id,
            'debe_cambiar_password' => $usuario->debe_cambiar_password,
        ]);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario creado correctamente.');
    }

    public function edit(Request $request, Usuario $usuario)
    {
        return view('usuarios.edit', $this->datosFormulario($usuario) + [
            'esYo' => $usuario->id === $request->user()->id,
        ]);
    }

    public function update(Request $request, Usuario $usuario): RedirectResponse
    {
        $esYo = $usuario->id === $request->user()->id;

        $datos = $request->validate(
            $this->reglas($usuario, $esYo),
            $this->mensajes(),
            $this->atributos()
        );

        // Nadie puede quitarse a si mismo el rol ni desactivarse
        if ($esYo) {
            $datos['rol_id'] = $usuario->rol_id;
            $activo = true;
        } else {
            $activo = $request->boolean('activo');
        }

        $this->exigirSucursalSiHaceFalta($datos);

        $nuevoRol = Rol::findOrFail($datos['rol_id']);
        $dejaDeSerAdmin = $nuevoRol->nombre !== 'administrador' || ! $activo;

        if ($dejaDeSerAdmin && $this->esUltimoAdminActivo($usuario)) {
            throw ValidationException::withMessages([
                'rol_id' => 'No puedes dejar al sistema sin un administrador activo.',
            ]);
        }

        $cambios = [
            'rol_id' => $datos['rol_id'],
            'sucursal_id' => $datos['sucursal_id'] ?? null,
            'correo' => $datos['correo'],
            'activo' => $activo,
        ];

        $cambioPassword = ! empty($datos['password']);
        if ($cambioPassword) {
            $cambios['password_hash'] = Hash::make($datos['password']);
            if ($nuevoRol?->nombre === 'socio') {
                $cambios['debe_cambiar_password'] = true;
            }
        }

        $usuario->update($cambios);

        // Si se desactivo o se cambio su contrasena, se cierran sus sesiones abiertas
        if (! $esYo && (! $activo || $cambioPassword)) {
            DB::table('sessions')->where('user_id', $usuario->id)->delete();
        }

        $this->bitacora($request, 'USUARIO_ACTUALIZADO', $usuario, [
            'correo' => $usuario->correo,
            'rol_id' => $usuario->rol_id,
            'activo' => $activo,
            'contrasena_cambiada' => $cambioPassword,
        ]);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado.');
    }

    public function cambiarEstado(Request $request, Usuario $usuario): RedirectResponse
    {
        if ($usuario->id === $request->user()->id) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        if ($usuario->activo && $this->esUltimoAdminActivo($usuario)) {
            return back()->with('error', 'No puedes desactivar al último administrador activo.');
        }

        $usuario->update(['activo' => ! $usuario->activo]);

        if (! $usuario->activo) {
            DB::table('sessions')->where('user_id', $usuario->id)->delete();
        }

        $this->bitacora($request, $usuario->activo ? 'USUARIO_ACTIVADO' : 'USUARIO_DESACTIVADO', $usuario, [
            'correo' => $usuario->correo,
        ]);

        return back()->with('ok', $usuario->activo ? 'Usuario activado.' : 'Usuario desactivado y sesiones cerradas.');
    }

    // ------------------------------------------------------------------

    private function datosFormulario(Usuario $usuario): array
    {
        $roles = Rol::query()
            ->whereIn('nombre', self::ROLES_ASIGNABLES)
            ->when($usuario->exists, fn ($q) => $q->orWhere('id', $usuario->rol_id))
            ->orderBy('id')
            ->get();

        return [
            'usuario' => $usuario,
            'roles' => $roles,
            'sucursales' => Sucursal::where('activa', true)->orderBy('nombre')->get(),
        ];
    }

    private function reglas(?Usuario $usuario, bool $esYo): array
    {
        $idsRoles = Rol::whereIn('nombre', self::ROLES_ASIGNABLES)->pluck('id')->all();
        $password = ['string', 'min:8', 'max:100', 'regex:/[A-Za-z]/', 'regex:/[0-9]/', 'confirmed'];

        return [
            'correo' => [
                'required', 'email', 'max:150',
                Rule::unique('usuarios', 'correo')->ignore($usuario?->id),
            ],
            'rol_id' => $esYo ? ['nullable'] : ['required', Rule::in($idsRoles)],
            'sucursal_id' => ['nullable', 'exists:sucursales,id'],
            'password' => $usuario ? array_merge(['nullable'], $password) : array_merge(['required'], $password),
        ];
    }

    /** Los roles que no son administrador deben pertenecer a una sucursal. */
    private function exigirSucursalSiHaceFalta(array $datos): void
    {
        $rol = Rol::find($datos['rol_id'] ?? null);

        if ($rol && $rol->nombre !== 'administrador' && empty($datos['sucursal_id'])) {
            throw ValidationException::withMessages([
                'sucursal_id' => 'Elige la sucursal para este rol.',
            ]);
        }
    }

    private function esUltimoAdminActivo(Usuario $usuario): bool
    {
        if (! $usuario->activo || $usuario->rol->nombre !== 'administrador') {
            return false;
        }

        return Usuario::where('activo', true)
            ->where('id', '!=', $usuario->id)
            ->whereHas('rol', fn ($r) => $r->where('nombre', 'administrador'))
            ->doesntExist();
    }

    private function bitacora(Request $request, string $accion, Usuario $usuario, array $detalle): void
    {
        Bitacora::create([
            'usuario_id' => $request->user()->id,
            'accion' => $accion,
            'tabla' => 'usuarios',
            'registro_id' => $usuario->id,
            'detalle' => $detalle,
        ]);
    }

    private function mensajes(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'email' => 'Escribe un correo válido.',
            'unique' => 'Ese correo ya está registrado.',
            'max' => 'El campo :attribute es demasiado largo.',
            'min' => 'El campo :attribute debe tener al menos :min caracteres.',
            'regex' => 'La contraseña debe incluir letras y números.',
            'confirmed' => 'Las contraseñas no coinciden.',
            'in' => 'El rol elegido no es válido.',
            'exists' => 'La sucursal elegida no existe.',
        ];
    }

    private function atributos(): array
    {
        return [
            'correo' => 'correo',
            'rol_id' => 'rol',
            'sucursal_id' => 'sucursal',
            'password' => 'contraseña',
        ];
    }
}
