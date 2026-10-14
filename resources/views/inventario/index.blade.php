@extends('layouts.panel')
@section('titulo', 'Inventario')
@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Inventario</h1>
    </div>
    <div class="franja"></div>
    @if(session('ok'))<div class="mb-4 p-3 bg-panel border-2 border-borde text-marca">{{ session('ok') }}</div>@endif
    <div class="bg-panel border-2 border-borde overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr><th class="px-5 py-3">Producto</th><th class="px-5 py-3">Stock</th><th class="px-5 py-3">Mínimo</th><th class="px-5 py-3">Ajuste</th></tr>
            </thead>
            <tbody>
                @foreach ($productos as $p)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3 font-semibold">{{ $p->nombre }}</td>
                        <td class="px-5 py-3 {{ $p->stock <= $p->stock_minimo ? 'text-peligro font-bold' : '' }}">{{ $p->stock }}</td>
                        <td class="px-5 py-3 text-suave">{{ $p->stock_minimo }}</td>
                        <td class="px-5 py-3">
                            <form method="POST" action="{{ route('inventario.ajustar', $p) }}" class="flex gap-2">
                                @csrf @method('PATCH')
                                <input type="number" name="stock" value="{{ $p->stock }}" min="0" class="campo" style="width:6rem">
                                <button class="titulo bg-marca text-sobre-marca px-3 py-1 text-sm hover:brightness-110 transition">Guardar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection