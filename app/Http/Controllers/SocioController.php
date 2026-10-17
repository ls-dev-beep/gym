<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Socio;
use App\Models\Usuario;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SocioController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $estado = $request->query('estado', 'activos'); // activos | inactivos | todos
        $usuario = $request->user();

        $socios = Socio::query()
            ->with([
                'membresias' => fn ($m) => $m->where('estado', 'activa')->orderByDesc('fecha_fin'),
                'membresias.plan',
            ])
            ->when($this->limitadoASucursal($request), fn ($x) => $x->where('sucursal_id', $usuario->sucursal_id))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nombre', 'like', "%{$q}%")
                        ->orWhere('apellidos', 'like', "%{$q}%")
                        ->orWhere('codigo', 'like', "%{$q}%")
                        ->orWhere('telefono', 'like', "%{$q}%")
                        ->orWhere('correo', 'like', "%{$q}%")
                        ->orWhereRaw("CONCAT(nombre, ' ', apellidos) like ?", ["%{$q}%"]);
                });
            })
            ->when($estado === 'activos', fn ($x) => $x->where('activo', true))
            ->when($estado === 'inactivos', fn ($x) => $x->where('activo', false))
            ->orderBy('apellidos')
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('socios.index', [
            'socios' => $socios,
            'q' => $q,
            'estado' => $estado,
            'puedeEditar' => $this->puedeEditar($request),
        ]);
    }

    public function create(Request $request)
    {
        return view('socios.create', $this->datosFormulario($request, new Socio()));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate(
            $this->reglas($this->esAdministrador($request)),
            $this->mensajes(),
            $this->atributos()
        );
        $datos = $this->prepararDatos($request, $datos);

        $cuentaCreada = null;
        $socio = DB::transaction(function () use ($datos, &$cuentaCreada) {
            // Codigo temporal; luego se reemplaza por S00001, S00002...
            $socio = Socio::create($datos + ['codigo' => 'TMP' . Str::random(10)]);
            $socio->update(['codigo' => 'S' . str_pad((string) $socio->id, 5, '0', STR_PAD_LEFT)]);

            if (! $socio->usuario_id) {
                $correo = $datos['correo'] ?? ('socio' . $socio->id . '@temp.local');
                $rolSocio = Rol::where('nombre', 'socio')->first();
                if ($rolSocio) {
                    // Si ya existe un usuario con ese correo, úsalo y actualiza rol si es necesario
                    $usuario = Usuario::where('correo', $correo)->first();
                    if ($usuario) {
                        if ($usuario->rol_id !== $rolSocio->id) {
                            $usuario->update(['rol_id' => $rolSocio->id, 'debe_cambiar_password' => true]);
                        }
                        $temporal = null; // ya tiene contraseña
                    } else {
                        $temporal = Str::random(12);
                        $usuario = Usuario::create([
                            'rol_id' => $rolSocio->id,
                            'sucursal_id' => $socio->sucursal_id,
                            'correo' => $correo,
                            'password_hash' => Hash::make($temporal),
                            'debe_cambiar_password' => true,
                            'activo' => true,
                        ]);
                    }
                    $socio->update(['usuario_id' => $usuario->id]);
                    $cuentaCreada = ['correo' => $correo, 'temporal' => $temporal];
                }
            }

            return $socio;
        });

        $mensaje = 'Socio registrado correctamente.';
        if ($cuentaCreada) {
            if ($cuentaCreada['temporal']) {
                $mensaje .= ' Cuenta creada: ' . $cuentaCreada['correo'] . ' / contraseña temporal: ' . $cuentaCreada['temporal'];
            } else {
                $mensaje .= ' Usuario vinculado a cuenta existente: ' . $cuentaCreada['correo'] . ' (debe cambiar contraseña al entrar).';
            }
        }

        return redirect()->route('socios.show', $socio)->with('ok', $mensaje);
    }

    public function show(Request $request, Socio $socio)
    {
        $this->restringirSucursal($request, $socio);

        $socio->load([
            'sucursal',
            'membresias' => fn ($m) => $m->orderByDesc('fecha_fin'),
            'membresias.plan',
            'asistencias' => fn ($a) => $a->latest('entrada_en')->limit(5),
            'pagos' => fn ($p) => $p->with('membresia.plan')->latest('pagado_en')->limit(5),
        ]);

        return view('socios.show', [
            'socio' => $socio,
            'puedeEditar' => $this->puedeEditar($request),
        ]);
    }

    public function edit(Request $request, Socio $socio)
    {
        $this->restringirSucursal($request, $socio);

        return view('socios.edit', $this->datosFormulario($request, $socio));
    }

    public function update(Request $request, Socio $socio): RedirectResponse
    {
        $this->restringirSucursal($request, $socio);

        $datos = $request->validate(
            $this->reglas($this->esAdministrador($request)),
            $this->mensajes(),
            $this->atributos()
        );
        $datos = $this->prepararDatos($request, $datos, $socio);

        $socio->update($datos);

        return redirect()->route('socios.show', $socio)->with('ok', 'Datos del socio actualizados.');
    }

    public function cambiarEstado(Request $request, Socio $socio): RedirectResponse
    {
        $this->restringirSucursal($request, $socio);

        $socio->update(['activo' => ! $socio->activo]);

        return back()->with('ok', $socio->activo ? 'Socio activado.' : 'Socio desactivado.');
    }

    // ------------------------------------------------------------------

    private function esAdministrador(Request $request): bool
    {
        return $request->user()->rol->nombre === 'administrador';
    }

    private function puedeEditar(Request $request): bool
    {
        return in_array($request->user()->rol->nombre, ['administrador', 'recepcion'], true);
    }

    /** Un usuario que no es administrador y tiene sucursal solo ve su sucursal. */
    private function limitadoASucursal(Request $request): bool
    {
        $u = $request->user();

        return $u->rol->nombre !== 'administrador' && $u->sucursal_id !== null;
    }

    private function restringirSucursal(Request $request, Socio $socio): void
    {
        if ($this->limitadoASucursal($request) && (int) $request->user()->sucursal_id !== (int) $socio->sucursal_id) {
            abort(403, 'Este socio pertenece a otra sucursal.');
        }
    }

    private function datosFormulario(Request $request, Socio $socio): array
    {
        return [
            'socio' => $socio,
            'sucursales' => Sucursal::where('activa', true)->orderBy('nombre')->get(),
            'puedeElegirSucursal' => $this->esAdministrador($request),
        ];
    }

    private function prepararDatos(Request $request, array $datos, ?Socio $socio = null): array
    {
        if (! $this->esAdministrador($request)) {
            $datos['sucursal_id'] = $socio?->sucursal_id
                ?? $request->user()->sucursal_id
                ?? Sucursal::value('id');
        }

        if ($request->hasFile('foto')) {
            if ($socio?->foto_url) {
                Storage::disk('public')->delete($socio->foto_url);
            }
            $datos['foto_url'] = $request->file('foto')->store('socios', 'public');
        }
        unset($datos['foto']);

        return $datos;
    }

    private function reglas(bool $esAdmin): array
    {
        return [
            'nombre' => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
            'sexo' => ['nullable', 'in:Masculino,Femenino,Otro'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'correo' => ['nullable', 'email', 'max:150'],
            'contacto_emergencia' => ['nullable', 'string', 'max:100'],
            'telefono_emergencia' => ['nullable', 'string', 'max:20'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
            'sucursal_id' => $esAdmin ? ['required', 'exists:sucursales,id'] : ['nullable'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ];
    }

    private function mensajes(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute no puede superar :max caracteres.',
            'email' => 'Escribe un correo válido.',
            'date' => 'Escribe una fecha válida.',
            'before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'in' => 'El valor elegido en :attribute no es válido.',
            'exists' => 'La sucursal elegida no existe.',
            'image' => 'El archivo debe ser una imagen.',
            'foto.max' => 'La foto no puede pesar más de 2 MB.',
        ];
    }

    private function atributos(): array
    {
        return [
            'nombre' => 'nombre',
            'apellidos' => 'apellidos',
            'fecha_nacimiento' => 'fecha de nacimiento',
            'telefono' => 'teléfono',
            'correo' => 'correo',
            'contacto_emergencia' => 'contacto de emergencia',
            'telefono_emergencia' => 'teléfono de emergencia',
            'observaciones' => 'observaciones',
            'sucursal_id' => 'sucursal',
            'foto' => 'foto',
        ];
    }
}
