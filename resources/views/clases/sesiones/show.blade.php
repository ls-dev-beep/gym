@extends('layouts.panel')

@section('titulo', $sesion->clase->nombre)

@section('contenido')
    @php
        $ocupados = $confirmados->count();
        $futura = $sesion->inicia_en->isFuture();
        $estadoSesion = $sesion->cancelada ? ['Cancelada', 'text-suave']
            : ($fin->isPast() ? ['Terminada', 'text-suave']
            : ($ocupados >= $sesion->cupo_maximo ? ['Llena', 'text-peligro'] : ['Con lugares', 'text-marca']));
        $etiquetasEstado = [
            'reservada' => ['Inscrito', 'text-marca'],
            'asistio' => ['Asistió', 'text-marca'],
            'no_asistio' => ['No asistió', 'text-peligro'],
        ];
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="titulo text-5xl {{ $sesion->cancelada ? 'line-through opacity-60' : '' }}">{{ $sesion->clase->nombre }}</h1>
            <p class="titulo text-2xl {{ $estadoSesion[1] }}">{{ $estadoSesion[0] }}</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('clases.index', ['semana' => $sesion->inicia_en->toDateString()]) }}"
               class="titulo border-2 border-borde text-suave text-lg px-5 py-2 hover:text-texto transition">Volver a la agenda</a>

            @if ($puedeGestionar && ! $sesion->cancelada && $futura)
                <form method="POST" action="{{ route('clases.sesiones.cancelar', $sesion) }}"
                      onsubmit="return confirm('¿Cancelar esta sesión? También se cancelarán todas sus reservaciones.')">
                    @csrf
                    @method('PATCH')
                    <button class="titulo border-2 border-peligro text-peligro text-lg px-5 py-2 hover:bg-peligro hover:text-white transition cursor-pointer">
                        Cancelar sesión
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="franja"></div>

    <section class="grid gap-4 grid-cols-[repeat(auto-fit,minmax(200px,1fr))]">
        <div class="bg-panel border-2 border-borde p-5">
            <p class="text-xs font-semibold uppercase text-suave">Cuándo</p>
            <p class="titulo text-3xl">{{ ucfirst($sesion->inicia_en->copy()->locale('es')->translatedFormat('l j \d\e F')) }}</p>
            <p class="text-suave">{{ $sesion->inicia_en->format('H:i') }} – {{ $fin->format('H:i') }}</p>
        </div>
        <div class="bg-panel border-2 border-borde p-5">
            <p class="text-xs font-semibold uppercase text-suave">Instructor</p>
            <p class="titulo text-3xl">{{ $sesion->instructor->nombre }} {{ $sesion->instructor->apellidos }}</p>
            <p class="text-suave">{{ $sesion->sucursal->nombre }}</p>
        </div>
        <div class="bg-marca text-sobre-marca p-5">
            <p class="text-xs font-bold uppercase">Lugares ocupados</p>
            <p class="titulo text-5xl">{{ $ocupados }} / {{ $sesion->cupo_maximo }}</p>
            @if ($espera->isNotEmpty())
                <p class="text-sm font-semibold">{{ $espera->count() }} en lista de espera</p>
            @endif
        </div>
    </section>

    @if ($miReservacion)
        @php
            $mensajesMiReservacion = [
                'reservada' => ['Estás inscrito en esta clase', 'border-marca text-marca'],
                'asistio' => ['Asististe a esta clase', 'border-marca text-marca'],
                'no_asistio' => ['No asististe a esta clase', 'border-peligro text-peligro'],
                'lista_espera' => ['Estás en la lista de espera', 'border-marca text-marca'],
                'cancelada' => ['Tu reservación fue cancelada', 'border-borde text-suave'],
            ];
            [$textoReservacion, $claseReservacion] = $mensajesMiReservacion[$miReservacion->estado] ?? ['Tienes una reservación en esta clase', 'border-borde text-suave'];
        @endphp
        <div class="bg-panel border-2 {{ $claseReservacion }} p-5">
            <p class="titulo text-2xl">{{ $textoReservacion }}</p>
        </div>
    @endif

    @if ($puedeGestionar && ! $sesion->cancelada && $futura)
        <form method="POST" action="{{ route('clases.reservar', $sesion) }}" class="flex flex-wrap gap-3">
            @csrf
            <input type="text" name="codigo" value="{{ old('codigo') }}" autocomplete="off" autocapitalize="characters"
                   class="campo flex-1 min-w-64 uppercase" placeholder="Código del socio para inscribirlo (ej. S00001)">
            <button class="titulo bg-marca text-sobre-marca text-xl px-8 py-3 hover:brightness-110 transition cursor-pointer">Inscribir</button>
        </form>
        @error('codigo') <p class="text-sm text-peligro -mt-4">{{ $message }}</p> @enderror
    @endif

    {{-- Las listas de inscritos solo las ve el personal; el socio solo observa --}}
    @if ($puedeGestionar || $puedeAsistencia)
    <section class="bg-panel border-2 border-borde">
        <h2 class="titulo text-2xl px-5 py-4 border-b-2 border-borde">Inscritos ({{ $ocupados }})</h2>

        @forelse ($confirmados as $r)
            @php [$etq, $clase] = $etiquetasEstado[$r->estado]; @endphp
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 border-b border-borde last:border-b-0">
                <div class="flex-1 min-w-48">
                    @if ($puedeGestionar)
                        <a href="{{ route('socios.show', $r->socio) }}" class="font-semibold hover:text-marca">{{ $r->socio->nombre }} {{ $r->socio->apellidos }}</a>
                    @else
                        <span class="font-semibold">{{ $r->socio->nombre }} {{ $r->socio->apellidos }}</span>
                    @endif
                    <span class="text-suave text-sm ml-2">{{ $r->socio->codigo }}</span>
                </div>

                <span class="titulo text-sm {{ $clase }}">{{ $etq }}</span>

                <div class="flex flex-wrap gap-4 text-sm font-semibold uppercase">
                    @if ($puedeAsistencia && ! $sesion->cancelada)
                        @foreach (['asistio' => 'Asistió', 'no_asistio' => 'No asistió'] as $valor => $texto)
                            @if ($r->estado !== $valor)
                                <form method="POST" action="{{ route('clases.reservaciones.asistencia', $r) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="{{ $valor }}">
                                    <button class="text-marca hover:underline cursor-pointer">{{ $texto }}</button>
                                </form>
                            @endif
                        @endforeach
                    @endif

                    @if ($puedeGestionar && $r->estado === 'reservada' && $futura)
                        <form method="POST" action="{{ route('clases.reservaciones.cancelar', $r) }}"
                              onsubmit="return confirm('¿Cancelar la reservación de este socio?')">
                            @csrf
                            @method('PATCH')
                            <button class="text-suave hover:text-peligro cursor-pointer">Cancelar</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="px-5 py-8 text-suave">Todavía no hay inscritos.</p>
        @endforelse
    </section>

    @if ($espera->isNotEmpty())
        <section class="bg-panel border-2 border-borde">
            <h2 class="titulo text-2xl px-5 py-4 border-b-2 border-borde">Lista de espera ({{ $espera->count() }})</h2>

            @foreach ($espera as $posicion => $r)
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 border-b border-borde last:border-b-0">
                    <span class="titulo text-xl text-suave w-10">{{ $posicion + 1 }}</span>
                    <div class="flex-1 min-w-48">
                        <span class="font-semibold">{{ $r->socio->nombre }} {{ $r->socio->apellidos }}</span>
                        <span class="text-suave text-sm ml-2">{{ $r->socio->codigo }}</span>
                    </div>

                    @if ($puedeGestionar && $futura)
                        <form method="POST" action="{{ route('clases.reservaciones.cancelar', $r) }}"
                              onsubmit="return confirm('¿Quitar a este socio de la lista de espera?')">
                            @csrf
                            @method('PATCH')
                            <button class="text-sm font-semibold uppercase text-suave hover:text-peligro cursor-pointer">Quitar</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </section>
    @endif
    @endif
@endsection
