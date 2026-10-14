@extends('layouts.panel')
@section('titulo', 'Activos')
@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Activos / Infraestructura</h1>
        <a href="{{ route('activos.create') }}" class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Nuevo activo</a>
    </div>
    <div class="franja"></div>
    @if(session('ok'))<div class="mb-4 p-3 bg-panel border-2 border-borde text-marca">{{ session('ok') }}</div>@endif
    <div class="bg-panel border-2 border-borde overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr><th class="px-5 py-3">Activo</th><th class="px-5 py-3">Tipo</th><th class="px-5 py-3">Código</th><th class="px-5 py-3">Estado</th><th class="px-5 py-3">Sucursal</th></tr>
            </thead>
            <tbody>
                @forelse ($activos as $a)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3 font-semibold">{{ $a->nombre }}</td>
                        <td class="px-5 py-3 text-suave">{{ $a->tipo }}</td>
                        <td class="px-5 py-3 text-suave">{{ $a->codigo }}</td>
                        <td class="px-5 py-3">{{ ucfirst($a->estado) }}</td>
                        <td class="px-5 py-3 text-suave">{{ $a->sucursal->nombre ?? '' }}</td>
                    </tr>
                @empty
                    <tr><td class="px-5 py-6 text-suave" colspan="5">Sin activos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection