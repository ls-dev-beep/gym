@extends('layouts.panel')

@section('titulo', $socio->nombre . ' ' . $socio->apellidos)

@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">{{ $socio->nombre }} {{ $socio->apellidos }}</h1>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('socios.index') }}"
               class="titulo border-2 border-borde text-suave text-lg px-5 py-2 hover:text-texto transition">Volver</a>

            @if ($puedeEditar)
                <a href="{{ route('socios.credencial', $socio) }}" target="_blank"
                   class="titulo border-2 border-borde text-suave text-lg px-5 py-2 hover:text-texto transition">Credencial</a>

                <form method="POST" action="{{ route('acceso.manual', $socio) }}">
                    @csrf
                    <button class="titulo border-2 border-marca text-marca text-lg px-5 py-2 hover:bg-marca hover:text-sobre-marca transition cursor-pointer">
                        Registrar entrada
                    </button>
                </form>

                <a href="{{ route('membresias.create', $socio) }}"
                   class="titulo bg-marca text-sobre-marca text-lg px-5 py-2 hover:brightness-110 transition">Nueva membresía</a>

                <a href="{{ route('socios.edit', $socio) }}"
                   class="titulo bg-marca text-sobre-marca text-lg px-5 py-2 hover:brightness-110 transition">Editar</a>

                <form method="POST" action="{{ route('socios.estado', $socio) }}">
                    @csrf
                    @method('PATCH')
                    <button class="titulo border-2 border-marca text-marca text-lg px-5 py-2 hover:bg-marca hover:text-sobre-marca transition cursor-pointer">
                        {{ $socio->activo ? 'Desactivar' : 'Activar' }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="franja"></div>

    <div class="grid gap-6 lg:grid-cols-[22rem_1fr]">
        {{-- Datos personales --}}
        <section class="bg-panel border-2 border-borde p-6 space-y-5">
            @if ($socio->foto_url)
                <img src="{{ asset('storage/' . $socio->foto_url) }}" alt="" class="w-full aspect-square object-cover">
            @else
                <div class="w-full aspect-square bg-borde titulo text-8xl text-suave flex items-center justify-center">
                    {{ mb_substr($socio->nombre, 0, 1) }}
                </div>
            @endif

            <div class="flex items-center justify-between">
                <span class="titulo text-2xl text-marca">{{ $socio->codigo }}</span>
                <span class="titulo text-sm {{ $socio->activo ? 'text-marca' : 'text-suave' }}">{{ $socio->activo ? 'Activo' : 'Inactivo' }}</span>
            </div>

            <dl class="space-y-3">
                @foreach ([
                    'Sucursal' => $socio->sucursal?->nombre,
                    'Teléfono' => $socio->telefono,
                    'Correo' => $socio->correo,
                    'Sexo' => $socio->sexo,
                    'Nacimiento' => $socio->fecha_nacimiento ? $socio->fecha_nacimiento->format('d/m/Y') . ' (' . $socio->fecha_nacimiento->age . ' años)' : null,
                    'Contacto de emergencia' => $socio->contacto_emergencia,
                    'Teléfono de emergencia' => $socio->telefono_emergencia,
                    'Registro' => $socio->fecha_registro?->format('d/m/Y'),
                ] as $etiqueta => $valor)
                    <div>
                        <dt class="text-xs uppercase text-suave">{{ $etiqueta }}</dt>
                        <dd>{{ $valor ?: '—' }}</dd>
                    </div>
                @endforeach
            </dl>

            @if ($socio->observaciones)
                <div>
                    <p class="text-xs uppercase text-suave">Observaciones</p>
                    <p class="whitespace-pre-line">{{ $socio->observaciones }}</p>
                </div>
            @endif
        </section>

        <div class="space-y-6">
            {{-- Membresías --}}
            <section class="bg-panel border-2 border-borde">
                <h2 class="titulo text-2xl px-5 py-4 border-b-2 border-borde">Membresías</h2>
                @forelse ($socio->membresias as $m)
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 border-b border-borde last:border-b-0">
                        <span class="font-semibold">{{ $m->plan->nombre }}</span>
                        <span class="text-suave">{{ $m->fecha_inicio->format('d/m/Y') }} → {{ $m->fecha_fin->format('d/m/Y') }}</span>
                        @php [$etiqueta, $clase] = $m->estadoVisible(); @endphp
                        <span class="titulo text-sm {{ $clase }}">{{ $etiqueta }}</span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-suave">Este socio todavía no tiene membresías.</p>
                @endforelse
            </section>

            {{-- Pagos --}}
            <section class="bg-panel border-2 border-borde">
                <div class="flex items-center justify-between px-5 py-4 border-b-2 border-borde">
                    <h2 class="titulo text-2xl">Pagos recientes</h2>
                    @if ($puedeEditar)
                        <a href="{{ route('pagos.index', ['q' => $socio->codigo]) }}"
                           class="text-sm font-semibold uppercase text-marca hover:underline">Ver todos</a>
                    @endif
                </div>
                @forelse ($socio->pagos as $p)
                    @php [$etiquetaPago, $clasePago] = $p->estadoVisible(); @endphp
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 border-b border-borde last:border-b-0">
                        <span class="text-suave">{{ $p->pagado_en->format('d/m/Y H:i') }}</span>
                        <span>{{ $p->concepto() }}</span>
                        @if ($puedeEditar)
                            <a href="{{ route('pagos.show', $p) }}" class="font-semibold hover:text-marca">${{ number_format($p->monto, 2) }}</a>
                        @else
                            <span class="font-semibold">${{ number_format($p->monto, 2) }}</span>
                        @endif
                        <span class="titulo text-sm {{ $clasePago }}">{{ $etiquetaPago }}</span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-suave">Sin pagos registrados.</p>
                @endforelse
            </section>

            {{-- Últimos accesos --}}
            <section class="bg-panel border-2 border-borde">
                <h2 class="titulo text-2xl px-5 py-4 border-b-2 border-borde">Últimos accesos</h2>
                @forelse ($socio->asistencias as $a)
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 border-b border-borde last:border-b-0">
                        <span>{{ $a->entrada_en->format('d/m/Y H:i') }}</span>
                        @if ($a->permitido)
                            <span class="titulo text-sm text-marca">Permitido</span>
                        @else
                            <span class="titulo text-sm text-peligro">Denegado</span>
                        @endif
                    </div>
                @empty
                    <p class="px-5 py-8 text-suave">Sin accesos registrados.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
