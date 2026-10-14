@extends('layouts.panel')

@section('titulo', 'Tipos de clase')

@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Tipos de clase</h1>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('clases.index') }}"
               class="titulo border-2 border-borde text-suave text-xl px-6 py-3 hover:text-texto transition">Ver agenda</a>
            <a href="{{ route('clases.tipos.create') }}"
               class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Nuevo tipo</a>
        </div>
    </div>

    <div class="franja"></div>

    <div class="bg-panel border-2 border-borde overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr>
                    <th class="px-5 py-3">Clase</th>
                    <th class="px-5 py-3">Duración</th>
                    <th class="px-5 py-3">Sesiones</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clases as $c)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3">
                            <p class="font-semibold">{{ $c->nombre }}</p>
                            @if ($c->descripcion) <p class="text-sm text-suave">{{ $c->descripcion }}</p> @endif
                        </td>
                        <td class="px-5 py-3">{{ $c->duracion_min }} min</td>
                        <td class="px-5 py-3 text-suave">{{ $c->sesiones_clase_count }}</td>
                        <td class="px-5 py-3">
                            <span class="titulo text-sm {{ $c->activa ? 'text-marca' : 'text-suave' }}">{{ $c->activa ? 'Activa' : 'Inactiva' }}</span>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('clases.tipos.edit', $c) }}" class="text-sm font-semibold uppercase text-marca hover:underline">Editar</a>
                            <form method="POST" action="{{ route('clases.tipos.estado', $c) }}" class="inline ml-4">
                                @csrf
                                @method('PATCH')
                                <button class="text-sm font-semibold uppercase text-suave hover:text-texto cursor-pointer">
                                    {{ $c->activa ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-suave">Todavía no hay tipos de clase. Crea el primero (Spinning, Yoga, Funcional…).</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
