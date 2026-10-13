@extends('layouts.panel')

@section('titulo', 'Corte de caja')

@section('contenido')
    @php
        $metodos = ['efectivo' => 'Efectivo', 'tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia', 'otro' => 'Otro'];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Corte de caja</h1>
        <a href="{{ route('pagos.index') }}"
           class="titulo border-2 border-borde text-suave text-lg px-5 py-2 hover:text-texto transition">Volver a pagos</a>
    </div>

    <div class="franja"></div>

    <form method="GET" action="{{ route('pagos.corte') }}" class="flex flex-wrap gap-3 items-center">
        <input type="date" name="fecha" value="{{ $fecha->toDateString() }}" class="campo w-auto" aria-label="Fecha del corte">
        <button class="titulo border-2 border-marca text-marca px-6 py-3 text-lg hover:bg-marca hover:text-sobre-marca transition cursor-pointer">Ver</button>
        <a href="{{ route('pagos.corte', ['fecha' => today()->subDay()->toDateString()]) }}" class="text-sm font-semibold uppercase text-suave hover:text-texto">Ayer</a>
        <a href="{{ route('pagos.corte') }}" class="text-sm font-semibold uppercase text-suave hover:text-texto">Hoy</a>
    </form>
    @error('fecha') <p class="text-sm text-peligro">{{ $message }}</p> @enderror

    <section class="grid gap-4 grid-cols-[repeat(auto-fit,minmax(200px,1fr))]">
        <div class="bg-marca text-sobre-marca p-5">
            <p class="text-sm font-bold uppercase">Total del día · {{ $fecha->format('d/m/Y') }}</p>
            <p class="titulo text-5xl">${{ number_format($total, 2) }}</p>
            <p class="text-sm font-semibold">{{ $cantidad }} {{ $cantidad === 1 ? 'cobro' : 'cobros' }}</p>
        </div>

        @foreach ($metodos as $clave => $texto)
            @php $fila = $porMetodo->get($clave); @endphp
            <div class="bg-panel border-2 border-borde p-5">
                <p class="text-sm font-semibold uppercase text-suave">{{ $texto }}</p>
                <p class="titulo text-4xl">${{ number_format($fila->total ?? 0, 2) }}</p>
                <p class="text-sm text-suave">{{ $fila->cantidad ?? 0 }} {{ ($fila->cantidad ?? 0) === 1 ? 'cobro' : 'cobros' }}</p>
            </div>
        @endforeach
    </section>

    @if ($porCajero->isNotEmpty())
        <section class="bg-panel border-2 border-borde">
            <h2 class="titulo text-2xl px-5 py-4 border-b-2 border-borde">Por cajero</h2>
            @foreach ($porCajero as $c)
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 border-b border-borde last:border-b-0">
                    <span class="font-semibold">{{ $c->usuario?->correo ?? 'Usuario eliminado' }}</span>
                    <span class="text-suave">{{ $c->cantidad }} {{ $c->cantidad === 1 ? 'cobro' : 'cobros' }}</span>
                    <span class="titulo text-xl">${{ number_format($c->total, 2) }}</span>
                </div>
            @endforeach
        </section>
    @endif

    <section class="bg-panel border-2 border-borde overflow-x-auto">
        <h2 class="titulo text-2xl px-5 py-4 border-b-2 border-borde">Movimientos</h2>
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr>
                    <th class="px-5 py-3">Hora</th>
                    <th class="px-5 py-3">Folio</th>
                    <th class="px-5 py-3">Socio</th>
                    <th class="px-5 py-3">Concepto</th>
                    <th class="px-5 py-3">Método</th>
                    <th class="px-5 py-3 text-right">Monto</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($movimientos as $p)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3 text-suave">{{ $p->pagado_en->format('H:i') }}</td>
                        <td class="px-5 py-3"><a href="{{ route('pagos.show', $p) }}" class="text-suave hover:text-marca">{{ $p->folio() }}</a></td>
                        <td class="px-5 py-3 font-semibold">{{ $p->socio->nombre }} {{ $p->socio->apellidos }}</td>
                        <td class="px-5 py-3 text-suave">{{ $p->concepto() }}</td>
                        <td class="px-5 py-3 capitalize">{{ $p->metodo }}</td>
                        <td class="px-5 py-3 text-right titulo text-xl">${{ number_format($p->monto, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-suave">No hubo cobros este día.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
