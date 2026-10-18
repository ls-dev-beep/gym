@extends('layouts.panel')
@section('titulo', 'Portal del socio')
@section('contenido')
    <h1 class="titulo text-5xl">Mi portal</h1>
    <div class="franja"></div>

    <section class="grid gap-4 md:grid-cols-2">
        <div class="bg-panel border-2 border-borde p-6">
            <h2 class="titulo text-2xl mb-2">Mi membresía</h2>
            @if($membresia)
                <p class="font-semibold">{{ $membresia->plan->nombre }}</p>
                <p class="text-suave">Vigente: {{ $membresia->fecha_inicio }} al {{ $membresia->fecha_fin }}</p>
            @else
                <p class="text-suave">No tienes una membresía vigente.</p>
            @endif
        </div>
        <div class="bg-panel border-2 border-borde p-6">
            <h2 class="titulo text-2xl mb-2">Mi rutina</h2>
            @if($rutina)
                <p class="font-semibold">{{ $rutina->nombre }}</p>
                <p class="text-suave">{{ $rutina->objetivo ?: 'Sin objetivo' }}</p>
                <a href="{{ route('rutinas.show', $rutina) }}" class="inline-block mt-3 font-semibold uppercase text-sm text-marca hover:underline">Ver rutina completa →</a>
            @else
                <p class="text-suave">Sin rutina asignada. Puedes consultar las <a href="{{ route('rutinas.index') }}" class="text-marca hover:underline">rutinas disponibles</a>.</p>
            @endif
        </div>
    </section>

    <section class="bg-panel border-2 border-borde p-6">
        <h2 class="titulo text-2xl mb-3">Pagos recientes</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                    <tr><th class="px-4 py-2">Fecha</th><th>Monto</th><th>Estado</th><th>Método</th></tr>
                </thead>
                <tbody>
                    @forelse($pagos as $p)
                        <tr class="border-b border-borde last:border-b-0">
                            <td class="px-4 py-2">{{ $p->pagado_en }}</td>
                            <td>${{ number_format($p->monto, 2) }}</td>
                            <td>{{ ucfirst($p->estado) }}</td>
                            <td>{{ $p->metodo }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-suave" colspan="4">Sin pagos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection