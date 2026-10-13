@extends('layouts.panel')

@section('titulo', 'Instructores')

@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Instructores</h1>
        <a href="{{ route('instructores.create') }}"
           class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Nuevo instructor</a>
    </div>

    <div class="franja"></div>

    <form method="GET" action="{{ route('instructores.index') }}" class="flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ $q }}" class="campo flex-1 min-w-64" placeholder="Buscar por nombre o especialidad">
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
                    <th class="px-5 py-3">Instructor</th>
                    <th class="px-5 py-3">Especialidad</th>
                    <th class="px-5 py-3">Teléfono</th>
                    <th class="px-5 py-3">Sucursal</th>
                    <th class="px-5 py-3">Cuenta de acceso</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($instructores as $i)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3 font-semibold">{{ $i->apellidos }}, {{ $i->nombre }}</td>
                        <td class="px-5 py-3 text-suave">{{ $i->especialidad ?: '—' }}</td>
                        <td class="px-5 py-3 text-suave">{{ $i->telefono ?: '—' }}</td>
                        <td class="px-5 py-3 text-suave">{{ $i->sucursal?->nombre }}</td>
                        <td class="px-5 py-3 text-suave">{{ $i->usuario?->correo ?? 'Sin cuenta' }}</td>
                        <td class="px-5 py-3">
                            <span class="titulo text-sm {{ $i->activo ? 'text-marca' : 'text-suave' }}">{{ $i->activo ? 'Activo' : 'Inactivo' }}</span>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('instructores.edit', $i) }}" class="text-sm font-semibold uppercase text-marca hover:underline">Editar</a>
                            <form method="POST" action="{{ route('instructores.estado', $i) }}" class="inline ml-4">
                                @csrf
                                @method('PATCH')
                                <button class="text-sm font-semibold uppercase text-suave hover:text-texto cursor-pointer">
                                    {{ $i->activo ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-suave">Todavía no hay instructores.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="space-y-3">
        <p class="text-sm text-suave">{{ $instructores->total() }} {{ $instructores->total() === 1 ? 'instructor' : 'instructores' }}</p>
        {{ $instructores->links('vendor.pagination.rudo') }}
    </div>
@endsection
