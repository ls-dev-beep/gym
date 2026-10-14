@extends('layouts.panel')

@section('titulo', 'Clases')

@section('contenido')
    @php
        $anterior = $inicio->copy()->subWeek()->toDateString();
        $siguiente = $inicio->copy()->addWeek()->toDateString();
        $rango = ucfirst($inicio->copy()->locale('es')->translatedFormat('j M'))
            . ' al ' . $fin->copy()->locale('es')->translatedFormat('j M Y');
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Clases</h1>

        <div class="flex flex-wrap gap-3">
            @if ($puedeGestionar)
                <a href="{{ route('clases.sesiones.create') }}"
                   class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Programar sesión</a>
            @endif
            @if ($esAdmin)
                <a href="{{ route('clases.tipos.index') }}"
                   class="titulo border-2 border-marca text-marca text-xl px-6 py-3 hover:bg-marca hover:text-sobre-marca transition">Tipos de clase</a>
            @endif
        </div>
    </div>

    <div class="franja"></div>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('clases.index', ['semana' => $anterior]) }}"
           class="titulo border-2 border-borde text-suave text-lg px-5 py-2 hover:text-texto transition">← Anterior</a>

        <div class="text-center">
            <p class="titulo text-2xl">Semana del {{ $rango }}</p>
            <a href="{{ route('clases.index') }}" class="text-sm font-semibold uppercase text-marca hover:underline">Ir a hoy</a>
        </div>

        <a href="{{ route('clases.index', ['semana' => $siguiente]) }}"
           class="titulo border-2 border-borde text-suave text-lg px-5 py-2 hover:text-texto transition">Siguiente →</a>
    </div>

    <div class="space-y-4">
        @foreach ($dias as $dia)
            @php $lista = $sesiones->get($dia->toDateString(), collect()); @endphp

            <section class="bg-panel border-2 {{ $dia->isToday() ? 'border-marca' : 'border-borde' }}">
                <h2 class="titulo text-2xl px-5 py-3 border-b-2 {{ $dia->isToday() ? 'border-marca text-marca' : 'border-borde' }}">
                    {{ ucfirst($dia->copy()->locale('es')->translatedFormat('l j \d\e F')) }}
                    @if ($dia->isToday()) <span class="text-sm">· hoy</span> @endif
                </h2>

                @forelse ($lista as $s)
                    @php
                        $termina = $s->inicia_en->copy()->addMinutes($s->clase->duracion_min);
                        if ($s->cancelada) { [$etq, $clase] = ['Cancelada', 'text-suave']; }
                        elseif ($termina->isPast()) { [$etq, $clase] = ['Terminada', 'text-suave']; }
                        elseif ($s->ocupados >= $s->cupo_maximo) { [$etq, $clase] = ['Llena', 'text-peligro']; }
                        else { [$etq, $clase] = ['Con lugares', 'text-marca']; }
                    @endphp

                    <a href="{{ route('clases.sesiones.show', $s) }}"
                       class="flex flex-wrap items-center gap-x-6 gap-y-1 px-5 py-3.5 border-b border-borde last:border-b-0 hover:bg-fondo {{ $s->cancelada ? 'opacity-60' : '' }}">
                        <span class="titulo text-xl w-36">{{ $s->inicia_en->format('H:i') }} – {{ $termina->format('H:i') }}</span>
                        <span class="font-semibold flex-1 min-w-40 {{ $s->cancelada ? 'line-through' : '' }}">{{ $s->clase->nombre }}</span>
                        <span class="text-suave min-w-40">{{ $s->instructor->nombre }} {{ $s->instructor->apellidos }}</span>
                        <span class="text-suave">
                            {{ $s->ocupados }}/{{ $s->cupo_maximo }}
                            @if ($s->en_espera > 0) <span class="text-xs">(+{{ $s->en_espera }} en espera)</span> @endif
                        </span>
                        <span class="titulo text-sm w-28 text-right {{ $clase }}">{{ $etq }}</span>
                    </a>
                @empty
                    <p class="px-5 py-4 text-suave text-sm">Sin clases este día.</p>
                @endforelse
            </section>
        @endforeach
    </div>
@endsection
