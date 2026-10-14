@extends('layouts.panel')

@section('titulo', 'Panel')

@section('contenido')
    <h1 class="titulo text-5xl">Panel</h1>
    <div class="franja"></div>

    @if ($stats)
        <section class="grid gap-4 grid-cols-[repeat(auto-fit,minmax(200px,1fr))]">
            <div class="bg-marca text-sobre-marca p-5">
                <p class="text-sm font-bold uppercase">Socios activos</p>
                <p class="titulo text-4xl md:text-6xl break-words">{{ $stats['socios'] }}</p>
            </div>
            <div class="bg-panel border-2 border-borde p-5">
                <p class="text-sm font-semibold uppercase text-suave">Ingresos de hoy</p>
                <p class="titulo text-3xl md:text-5xl break-words">${{ number_format($stats['ingresos'], 2) }}</p>
            </div>
            <div class="bg-panel border-2 border-borde p-5">
                <p class="text-sm font-semibold uppercase text-suave">Asistencias hoy</p>
                <p class="titulo text-4xl md:text-6xl break-words">{{ $stats['asistencias'] }}</p>
            </div>
            <div class="bg-panel border-2 border-borde p-5">
                <p class="text-sm font-semibold uppercase text-suave">Membresías por vencer (7 días)</p>
                <p class="titulo text-4xl md:text-6xl break-words text-marca">{{ $stats['por_vencer'] }}</p>
            </div>
        </section>

        <section class="bg-panel border-2 border-borde">
            <h2 class="titulo text-2xl px-5 py-4 border-b-2 border-borde">Últimos accesos</h2>

            @forelse ($accesos as $a)
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 border-b border-borde last:border-b-0">
                    <span class="font-semibold">{{ $a->socio->nombre }} {{ $a->socio->apellidos }}</span>
                    <span class="text-suave">
                        {{ $a->membresia?->plan?->nombre ?? 'Sin membresía' }} · {{ $a->entrada_en->format('d/m H:i') }}
                    </span>
                    @if ($a->permitido)
                        <span class="titulo text-sm text-marca">Permitido</span>
                    @else
                        <span class="titulo text-sm text-peligro">Denegado</span>
                    @endif
                </div>
            @empty
                <p class="px-5 py-8 text-suave">Aún no hay accesos registrados.</p>
            @endforelse
        </section>
    @else
        <div class="bg-panel border-2 border-borde p-6">
            <p class="titulo text-2xl">Bienvenido</p>
            <p class="text-suave mt-1">{{ auth()->user()->correo }}</p>
        </div>
    @endif
@endsection
