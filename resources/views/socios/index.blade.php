@extends('layouts.panel')

@section('titulo', 'Socios')

@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Socios</h1>

        @if ($puedeEditar)
            <a href="{{ route('socios.create') }}"
               class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Nuevo socio</a>
        @endif
    </div>

    <div class="franja"></div>

    <form method="GET" action="{{ route('socios.index') }}" class="flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ $q }}" class="campo flex-1 min-w-64"
               placeholder="Buscar por nombre, código, teléfono o correo">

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
                    <th class="px-5 py-3">Socio</th>
                    <th class="px-5 py-3">Código</th>
                    <th class="px-5 py-3">Teléfono</th>
                    <th class="px-5 py-3">Membresía</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($socios as $socio)
                    @php $m = $socio->membresias->first(); @endphp
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                @if ($socio->foto_url)
                                    <img src="{{ asset('storage/' . $socio->foto_url) }}" alt="" class="size-10 object-cover">
                                @else
                                    <div class="size-10 bg-borde titulo flex items-center justify-center text-suave">{{ mb_substr($socio->nombre, 0, 1) }}</div>
                                @endif
                                <a href="{{ route('socios.show', $socio) }}" class="font-semibold hover:text-marca">
                                    {{ $socio->apellidos }}, {{ $socio->nombre }}
                                </a>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-suave">{{ $socio->codigo }}</td>
                        <td class="px-5 py-3 text-suave">{{ $socio->telefono ?: '—' }}</td>
                        <td class="px-5 py-3">
                            @if (! $m)
                                <span class="text-suave">Sin membresía activa</span>
                            @elseif ($m->fecha_fin->lt(today()))
                                <span class="text-peligro font-semibold">Vencida el {{ $m->fecha_fin->format('d/m/Y') }}</span>
                            @else
                                <span>{{ $m->plan->nombre }} · vence {{ $m->fecha_fin->format('d/m/Y') }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            @if ($socio->activo)
                                <span class="titulo text-sm text-marca">Activo</span>
                            @else
                                <span class="titulo text-sm text-suave">Inactivo</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('socios.show', $socio) }}" class="text-sm font-semibold uppercase hover:text-marca">Ver</a>
                            @if ($puedeEditar)
                                <a href="{{ route('socios.edit', $socio) }}" class="text-sm font-semibold uppercase text-marca ml-4 hover:underline">Editar</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-suave">No se encontraron socios.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="space-y-3">
        <p class="text-sm text-suave">{{ $socios->total() }} {{ $socios->total() === 1 ? 'socio' : 'socios' }}</p>
        {{ $socios->links('vendor.pagination.rudo') }}
    </div>
@endsection
