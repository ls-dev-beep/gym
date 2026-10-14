@extends('layouts.panel')
@section('titulo', 'Ejercicios')
@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Ejercicios</h1>
        <a href="{{ route('ejercicios.create') }}" class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Nuevo ejercicio</a>
    </div>
    <div class="franja"></div>
    @if(session('ok'))<div class="mb-4 p-3 bg-panel border-2 border-borde text-marca">{{ session('ok') }}</div>@endif
    <div class="bg-panel border-2 border-borde overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr><th class="px-5 py-3">Nombre</th><th class="px-5 py-3">Grupo muscular</th><th class="px-5 py-3"></th></tr>
            </thead>
            <tbody>
                @forelse ($ejercicios as $e)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3 font-semibold">{{ $e->nombre }}</td>
                        <td class="px-5 py-3 text-suave">{{ $e->grupo_muscular }}</td>
                        <td class="px-5 py-3">
                            <a href="{{ route('ejercicios.edit',$e) }}" class="text-marca hover:underline mr-3">Editar</a>
                            <form action="{{ route('ejercicios.destroy',$e) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-peligro hover:underline">Eliminar</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-5 py-6 text-suave" colspan="3">Sin ejercicios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection