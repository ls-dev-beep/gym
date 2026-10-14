@extends('layouts.panel')
@section('titulo', 'Ventas')
@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Ventas</h1>
        <a href="{{ route('ventas.create') }}" class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Nueva venta</a>
    </div>
    <div class="franja"></div>
    @if(session('ok'))<div class="mb-4 p-3 bg-panel border-2 border-borde text-marca">{{ session('ok') }}</div>@endif
    <div class="bg-panel border-2 border-borde overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr><th class="px-5 py-3">Folio</th><th class="px-5 py-3">Socio</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Fecha</th><th class="px-5 py-3"></th></tr>
            </thead>
            <tbody>
                @forelse ($ventas as $v)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3">{{ $v->id }}</td>
                        <td class="px-5 py-3">{{ $v->socio->nombre ?? 'Mostrador' }}</td>
                        <td class="px-5 py-3 titulo text-xl">${{ number_format($v->total, 2) }}</td>
                        <td class="px-5 py-3 text-suave">{{ $v->vendida_en }}</td>
                        <td class="px-5 py-3"><a href="{{ route('ventas.show',$v) }}" class="text-marca hover:underline">Ver</a></td>
                    </tr>
                @empty
                    <tr><td class="px-5 py-6 text-suave" colspan="5">Sin ventas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection