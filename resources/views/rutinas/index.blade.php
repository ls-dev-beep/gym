@extends('layouts.panel')
@section('titulo', 'Rutinas')
@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Rutinas</h1>
        @if ($puedeCrear)
            <a href="{{ route('rutinas.create') }}" class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Nueva rutina</a>
        @endif
    </div>
    <div class="franja"></div>
    @if(session('ok'))<div class="mb-4 p-3 bg-panel border-2 border-borde text-marca">{{ session('ok') }}</div>@endif
    <div class="bg-panel border-2 border-borde overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde"><tr><th class="px-5 py-3">Rutina</th><th class="px-5 py-3">Socio</th><th class="px-5 py-3">Instructor</th><th class="px-5 py-3">Vigencia</th><th class="px-5 py-3">Estado</th></tr></thead>
            <tbody>
                @forelse ($rutinas as $r)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3 font-semibold"><a href="{{ route('rutinas.show', $r) }}" class="hover:text-marca">{{ $r->nombre }}</a> @if($r->objetivo)<span class="text-suave text-sm">— {{ $r->objetivo }}</span>@endif</td>
                        <td class="px-5 py-3">{{ $r->socio->nombre ?? '' }}</td>
                        <td class="px-5 py-3 text-suave">{{ $r->instructor->nombre ?? '-' }}</td>
                        <td class="px-5 py-3 text-suave">{{ $r->fecha_inicio }} → {{ $r->fecha_fin ?? 'indefinido' }}</td>
                        <td class="px-5 py-3">{{ $r->activa ? 'Activa' : 'Inactiva' }}</td>
                    </tr>
                @empty
                    <tr><td class="px-5 py-6 text-suave" colspan="5">Sin rutinas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection