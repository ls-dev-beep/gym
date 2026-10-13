@extends('layouts.panel')

@section('titulo', 'Usuarios')

@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Usuarios</h1>
        <a href="{{ route('usuarios.create') }}"
           class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Nuevo usuario</a>
    </div>

    <div class="franja"></div>

    <form method="GET" action="{{ route('usuarios.index') }}" class="flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ $q }}" class="campo flex-1 min-w-64" placeholder="Buscar por correo">

        <select name="rol" class="campo w-auto">
            <option value="">Todos los roles</option>
            @foreach ($roles as $rol)
                <option value="{{ $rol->id }}" @selected((string) $rolId === (string) $rol->id)>{{ $rol->etiqueta() }}</option>
            @endforeach
        </select>

        <select name="estado" class="campo w-auto">
            <option value="activos" @selected($estado === 'activos')>Activos</option>
            <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
            <option value="todos" @selected($estado === 'todos')>Todos</option>
        </select>

        <button class="titulo border-2 border-marca text-marca px-6 text-lg hover:bg-marca hover:text-sobre-marca transition cursor-pointer">
            Buscar
        </button>
    </form>

    <div class="bg-panel border-2 border-borde overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr>
                    <th class="px-5 py-3">Correo</th>
                    <th class="px-5 py-3">Rol</th>
                    <th class="px-5 py-3">Sucursal</th>
                    <th class="px-5 py-3">Último acceso</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($usuarios as $u)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3 font-semibold">
                            {{ $u->correo }}
                            @if ($u->id === auth()->id())
                                <span class="ml-2 text-xs uppercase text-marca">(tú)</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">{{ $u->rol->etiqueta() }}</td>
                        <td class="px-5 py-3 text-suave">{{ $u->sucursal?->nombre ?? 'Todas' }}</td>
                        <td class="px-5 py-3 text-suave">{{ $u->ultimo_acceso?->format('d/m/Y H:i') ?? 'Nunca' }}</td>
                        <td class="px-5 py-3">
                            <span class="titulo text-sm {{ $u->activo ? 'text-marca' : 'text-suave' }}">{{ $u->activo ? 'Activo' : 'Inactivo' }}</span>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('usuarios.edit', $u) }}" class="text-sm font-semibold uppercase text-marca hover:underline">Editar</a>
                            @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('usuarios.estado', $u) }}" class="inline ml-4"
                                      onsubmit="return confirm('{{ $u->activo ? '¿Desactivar este usuario? Se cerrarán sus sesiones.' : '¿Activar este usuario?' }}')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="text-sm font-semibold uppercase text-suave hover:text-texto cursor-pointer">
                                        {{ $u->activo ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-suave">No se encontraron usuarios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="space-y-3">
        <p class="text-sm text-suave">{{ $usuarios->total() }} {{ $usuarios->total() === 1 ? 'usuario' : 'usuarios' }}</p>
        {{ $usuarios->links('vendor.pagination.rudo') }}
    </div>
@endsection
