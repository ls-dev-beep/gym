@extends('layouts.panel')

@section('titulo', 'Planes')

@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Planes</h1>
        <a href="{{ route('planes.create') }}"
           class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Nuevo plan</a>
    </div>

    <div class="franja"></div>

    <div class="bg-panel border-2 border-borde overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr>
                    <th class="px-5 py-3">Plan</th>
                    <th class="px-5 py-3">Duración</th>
                    <th class="px-5 py-3">Precio</th>
                    <th class="px-5 py-3">Congelamientos</th>
                    <th class="px-5 py-3">Membresías</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($planes as $plan)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3">
                            <p class="font-semibold">{{ $plan->nombre }}</p>
                            @if ($plan->descripcion)
                                <p class="text-sm text-suave">{{ $plan->descripcion }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3">{{ $plan->duracion_dias }} días</td>
                        <td class="px-5 py-3 titulo text-xl">${{ number_format($plan->precio, 2) }}</td>
                        <td class="px-5 py-3 text-suave">{{ $plan->max_congelamientos }}</td>
                        <td class="px-5 py-3 text-suave">{{ $plan->membresias_count }}</td>
                        <td class="px-5 py-3">
                            <span class="titulo text-sm {{ $plan->activo ? 'text-marca' : 'text-suave' }}">{{ $plan->activo ? 'Activo' : 'Inactivo' }}</span>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('planes.edit', $plan) }}" class="text-sm font-semibold uppercase text-marca hover:underline">Editar</a>
                            <form method="POST" action="{{ route('planes.estado', $plan) }}" class="inline ml-4">
                                @csrf
                                @method('PATCH')
                                <button class="text-sm font-semibold uppercase text-suave hover:text-texto cursor-pointer">
                                    {{ $plan->activo ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-suave">Todavía no hay planes. Crea el primero con "Nuevo plan".</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
