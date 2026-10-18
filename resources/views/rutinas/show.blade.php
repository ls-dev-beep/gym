@extends('layouts.panel')
@section('titulo', $rutina->nombre)
@section('contenido')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="titulo text-5xl {{ $rutina->activa ? '' : 'opacity-60' }}">{{ $rutina->nombre }}</h1>
            <p class="titulo text-2xl {{ $rutina->activa ? 'text-marca' : 'text-suave' }}">{{ $rutina->activa ? 'Activa' : 'Inactiva' }}</p>
        </div>
        <a href="{{ route('rutinas.index') }}"
           class="titulo border-2 border-borde text-suave text-lg px-5 py-2 hover:text-texto transition">Volver a rutinas</a>
    </div>

    <div class="franja"></div>

    <section class="grid gap-4 grid-cols-[repeat(auto-fit,minmax(200px,1fr))]">
        <div class="bg-panel border-2 border-borde p-5">
            <p class="text-xs font-semibold uppercase text-suave">Objetivo</p>
            <p class="titulo text-3xl">{{ $rutina->objetivo ?: '—' }}</p>
        </div>
        <div class="bg-panel border-2 border-borde p-5">
            <p class="text-xs font-semibold uppercase text-suave">Vigencia</p>
            <p class="titulo text-3xl">{{ $rutina->fecha_inicio?->format('d/m/Y') ?? '—' }}</p>
            <p class="text-suave">{{ $rutina->fecha_fin ? 'hasta ' . $rutina->fecha_fin->format('d/m/Y') : 'sin fecha fin' }}</p>
        </div>
        <div class="bg-panel border-2 border-borde p-5">
            <p class="text-xs font-semibold uppercase text-suave">Instructor</p>
            <p class="titulo text-3xl">{{ $rutina->instructor ? $rutina->instructor->nombre . ' ' . $rutina->instructor->apellidos : '—' }}</p>
            @if ($rutina->socio)
                <p class="text-suave">Asignada a: {{ $rutina->socio->nombre }} {{ $rutina->socio->apellidos }}</p>
            @else
                <p class="text-suave">Rutina general</p>
            @endif
        </div>
    </section>

    @if ($rutina->contenido)
        <section class="bg-panel border-2 border-borde p-6">
            <h2 class="titulo text-2xl mb-3">Contenido</h2>
            <p class="whitespace-pre-wrap">{{ $rutina->contenido }}</p>
        </section>
    @endif

    <section class="bg-panel border-2 border-borde">
        <h2 class="titulo text-2xl px-5 py-4 border-b-2 border-borde">Ejercicios ({{ $rutina->rutinaEjercicios->count() }})</h2>

        @forelse ($rutina->rutinaEjercicios as $re)
            <div class="flex flex-wrap items-center gap-x-6 gap-y-1 px-5 py-3.5 border-b border-borde last:border-b-0">
                <span class="titulo text-xl w-10 text-suave">{{ $re->orden }}</span>
                <span class="font-semibold flex-1 min-w-40">{{ $re->ejercicio->nombre ?? 'Ejercicio eliminado' }}</span>
                <span class="text-suave min-w-32">{{ $re->ejercicio->grupo_muscular ?? '' }}</span>
                <span class="text-suave w-28">{{ $re->series ? $re->series . ' series' : '—' }}</span>
                <span class="text-suave w-28">{{ $re->repeticiones ? $re->repeticiones . ' reps' : '—' }}</span>
                <span class="text-suave w-36">{{ ($re->descanso_seg !== null && $re->descanso_seg !== '') ? $re->descanso_seg . 's descanso' : '' }}</span>
            </div>
        @empty
            <p class="px-5 py-8 text-suave">Esta rutina aún no tiene ejercicios detallados.</p>
        @endforelse
    </section>
@endsection
