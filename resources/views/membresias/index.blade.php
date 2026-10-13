@extends('layouts.panel')

@section('titulo', 'Membresías')

@section('contenido')
    <h1 class="titulo text-5xl">Membresías</h1>
    <div class="franja"></div>

    <form method="GET" action="{{ route('membresias.index') }}" class="flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ $q }}" class="campo flex-1 min-w-64"
               placeholder="Buscar socio por nombre o código">

        <select name="estado" class="campo w-auto">
            <option value="vigentes" @selected($estado === 'vigentes')>Vigentes</option>
            <option value="por_vencer" @selected($estado === 'por_vencer')>Por vencer (7 días)</option>
            <option value="vencidas" @selected($estado === 'vencidas')>Vencidas</option>
            <option value="canceladas" @selected($estado === 'canceladas')>Canceladas</option>
            <option value="todas" @selected($estado === 'todas')>Todas</option>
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
                    <th class="px-5 py-3">Plan</th>
                    <th class="px-5 py-3">Inicio</th>
                    <th class="px-5 py-3">Vence</th>
                    <th class="px-5 py-3">Precio</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($membresias as $m)
                    @php [$etiqueta, $clase] = $m->estadoVisible(); @endphp
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3">
                            <a href="{{ route('socios.show', $m->socio) }}" class="font-semibold hover:text-marca">
                                {{ $m->socio->apellidos }}, {{ $m->socio->nombre }}
                            </a>
                            <p class="text-xs text-suave">{{ $m->socio->codigo }}</p>
                        </td>
                        <td class="px-5 py-3">{{ $m->plan->nombre }}</td>
                        <td class="px-5 py-3 text-suave">{{ $m->fecha_inicio->format('d/m/Y') }}</td>
                        <td class="px-5 py-3">{{ $m->fecha_fin->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-suave">${{ number_format($m->precio_final, 2) }}</td>
                        <td class="px-5 py-3"><span class="titulo text-sm {{ $clase }}">{{ $etiqueta }}</span></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('membresias.create', $m->socio) }}" class="text-sm font-semibold uppercase text-marca hover:underline">Renovar</a>
                            @if ($m->estado === 'activa')
                                <form method="POST" action="{{ route('membresias.cancelar', $m) }}" class="inline ml-4"
                                      onsubmit="return confirm('¿Cancelar esta membresía?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="text-sm font-semibold uppercase text-suave hover:text-peligro cursor-pointer">Cancelar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-suave">No hay membresías con ese filtro.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="space-y-3">
        <p class="text-sm text-suave">{{ $membresias->total() }} {{ $membresias->total() === 1 ? 'membresía' : 'membresías' }}</p>
        {{ $membresias->links('vendor.pagination.rudo') }}
    </div>
@endsection
