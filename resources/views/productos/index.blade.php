@extends('layouts.panel')

@section('titulo', 'Productos')

@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Productos</h1>
        <a href="{{ route('productos.create') }}" class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Nuevo producto</a>
    </div>

    <div class="franja"></div>

    @if(session('ok'))<div class="mb-4 p-3 bg-panel border-2 border-borde text-marca">{{ session('ok') }}</div>@endif

    <div class="bg-panel border-2 border-borde overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr>
                    <th class="px-5 py-3">Producto</th>
                    <th class="px-5 py-3">SKU</th>
                    <th class="px-5 py-3">Precio</th>
                    <th class="px-5 py-3">Stock</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($productos as $p)
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3 font-semibold">{{ $p->nombre }}</td>
                        <td class="px-5 py-3 text-suave">{{ $p->sku }}</td>
                        <td class="px-5 py-3 titulo text-xl">${{ number_format($p->precio, 2) }}</td>
                        <td class="px-5 py-3 text-suave">{{ $p->stock }} (min {{ $p->stock_minimo }})</td>
                        <td class="px-5 py-3">{{ $p->activo ? 'Activo' : 'Inactivo' }}</td>
                        <td class="px-5 py-3">
                            <a href="{{ route('productos.edit', $p) }}" class="text-marca hover:underline">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-5 py-6 text-suave" colspan="6">Sin productos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection