@extends('layouts.panel')
@section('titulo', 'Reportes')
@section('contenido')
    <h1 class="titulo text-5xl">Reportes</h1>
    <div class="franja"></div>
    <div class="grid gap-4 md:grid-cols-3">
        <div class="bg-panel border-2 border-borde p-6"><p class="text-xs uppercase text-suave">Socios activos</p><p class="titulo text-4xl">{{ $stats['socios_activos'] }}</p></div>
        <div class="bg-panel border-2 border-borde p-6"><p class="text-xs uppercase text-suave">Ventas del mes</p><p class="titulo text-4xl">{{ $stats['ventas_mes'] }}</p></div>
        <div class="bg-panel border-2 border-borde p-6"><p class="text-xs uppercase text-suave">Ingresos del mes</p><p class="titulo text-4xl">${{ number_format($stats['ingresos_mes'], 2) }}</p></div>
    </div>
    <div class="mt-6 bg-panel border-2 border-borde p-6">
        <h2 class="titulo text-2xl mb-3">Top productos</h2>
        <ul class="space-y-1">
            @foreach($stats['top_productos'] as $p)
                <li class="flex justify-between"><span>{{ $p->nombre }}</span><span class="titulo">{{ $p->total }}</span></li>
            @endforeach
        </ul>
    </div>
@endsection