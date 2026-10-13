@extends('layouts.panel')

@section('titulo', 'Control de acceso')

@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Control de acceso</h1>
        <a href="{{ route('quiosco.index') }}" target="_blank"
           class="titulo border-2 border-marca text-marca text-xl px-6 py-3 hover:bg-marca hover:text-sobre-marca transition">
            Abrir pantalla de entrada
        </a>
    </div>
    <div class="franja"></div>

    <form method="POST" action="{{ route('acceso.registrar') }}" class="flex flex-wrap gap-3">
        @csrf
        <input id="codigo" name="codigo" type="text" autofocus autocomplete="off" autocapitalize="characters"
               class="campo flex-1 min-w-64 text-2xl uppercase"
               placeholder="Escanea el QR o escribe el código (ej. S00001)">
        <button class="titulo bg-marca text-sobre-marca text-xl px-8 py-3 hover:brightness-110 transition cursor-pointer">
            Registrar
        </button>
    </form>
    @error('codigo') <p class="text-sm text-peligro -mt-4">{{ $message }}</p> @enderror

    @if ($resultado)
        @php
            $ok = $resultado['permitido'] ?? false;
            $noEncontrado = $resultado['no_encontrado'] ?? false;
        @endphp

        <section id="resultado"
                 class="p-6 flex flex-wrap items-center gap-6
                        {{ $noEncontrado ? 'bg-panel border-2 border-peligro' : ($ok ? 'bg-marca text-sobre-marca' : 'bg-peligro text-white') }}">
            @if ($noEncontrado)
                <div>
                    <p class="titulo text-5xl text-peligro">Código no encontrado</p>
                    <p class="text-suave mt-1">{{ $resultado['codigo'] }}</p>
                </div>
            @elseif ($socioResultado)
                @if ($socioResultado->foto_url)
                    <img src="{{ asset('storage/' . $socioResultado->foto_url) }}" alt="" class="size-32 object-cover">
                @else
                    <div class="size-32 bg-black/30 titulo text-6xl flex items-center justify-center">{{ mb_substr($socioResultado->nombre, 0, 1) }}</div>
                @endif

                <div class="flex-1 min-w-64 space-y-1">
                    <p class="titulo text-6xl">{{ $ok ? 'Permitido' : 'Denegado' }}</p>
                    <p class="text-2xl font-bold uppercase">{{ $socioResultado->nombre }} {{ $socioResultado->apellidos }}</p>
                    <p class="font-semibold">
                        {{ $socioResultado->codigo }}
                        @if ($resultado['plan']) · {{ $resultado['plan'] }} · vence {{ $resultado['vence'] }} @endif
                    </p>

                    @if ($resultado['motivo'])
                        <p class="text-xl font-bold">{{ $resultado['motivo'] }}</p>
                    @endif

                    @if ($resultado['repetido'])
                        <p class="font-semibold">Su entrada ya se registró hace un momento.</p>
                    @endif

                    @if ($ok && $resultado['dias'] !== null && $resultado['dias'] <= 7)
                        <p class="font-semibold">
                            {{ $resultado['dias'] === 0 ? 'Su membresía vence hoy.' : 'Su membresía vence en ' . $resultado['dias'] . ' ' . ($resultado['dias'] === 1 ? 'día' : 'días') . '.' }}
                        </p>
                    @endif

                    @if ($resultado['adeudo'] > 0)
                        <p class="inline-block bg-black text-white px-3 py-1 font-bold uppercase mt-2">
                            Adeudo pendiente: ${{ number_format($resultado['adeudo'], 2) }}
                        </p>
                    @endif
                </div>
            @endif
        </section>
    @endif

    <section class="grid gap-4 grid-cols-[repeat(auto-fit,minmax(200px,1fr))]">
        <div class="bg-panel border-2 border-borde p-5">
            <p class="text-sm font-semibold uppercase text-suave">Entradas de hoy</p>
            <p class="titulo text-6xl text-marca">{{ $permitidos }}</p>
        </div>
        <div class="bg-panel border-2 border-borde p-5">
            <p class="text-sm font-semibold uppercase text-suave">Accesos denegados hoy</p>
            <p class="titulo text-6xl {{ $denegados > 0 ? 'text-peligro' : '' }}">{{ $denegados }}</p>
        </div>
    </section>

    <section class="bg-panel border-2 border-borde">
        <h2 class="titulo text-2xl px-5 py-4 border-b-2 border-borde">Registros de hoy</h2>

        @forelse ($recientes as $a)
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 border-b border-borde last:border-b-0">
                <span class="text-suave w-16">{{ $a->entrada_en->format('H:i') }}</span>
                <a href="{{ route('socios.show', $a->socio) }}" class="font-semibold flex-1 min-w-48 hover:text-marca">
                    {{ $a->socio->nombre }} {{ $a->socio->apellidos }}
                </a>
                <span class="text-suave text-sm uppercase">{{ $a->metodo }}</span>
                @if ($a->permitido)
                    <span class="titulo text-sm text-marca">Permitido</span>
                @else
                    <span class="titulo text-sm text-peligro">Denegado</span>
                @endif
            </div>
        @empty
            <p class="px-5 py-8 text-suave">Todavía no hay registros hoy.</p>
        @endforelse
    </section>

    <script>
        // Deja siempre listo el campo para el siguiente escaneo
        const campo = document.getElementById('codigo');
        campo?.focus();
        document.addEventListener('click', function (e) {
            if (!e.target.closest('a, button, select, input, textarea')) campo?.focus();
        });
        // El resultado se oculta solo a los 10 segundos
        setTimeout(function () { document.getElementById('resultado')?.remove(); }, 10000);
    </script>
@endsection
