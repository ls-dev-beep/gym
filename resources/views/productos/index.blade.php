@extends('layouts.panel')

@section('contenido')
<div class="max-w-6xl mx-auto p-4">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Productos</h1>
        <a href="{{ route('productos.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">Nuevo producto</a>
    </div>
    @if(session('ok'))<div class="mb-3 p-2 bg-green-100 rounded">{{ session('ok') }}</div>@endif
    <table class="w-full border">
        <thead><tr class="bg-gray-100"><th class="p-2">Nombre</th><th>SKU</th><th>Precio</th><th>Stock</th><th>Activo</th><th></th></tr></thead>
        <tbody>
        @foreach($productos as $p)
            <tr class="border-t">
                <td class="p-2">{{ $p->nombre }}</td>
                <td class="p-2">{{ $p->sku }}</td>
                <td class="p-2">${{ number_format($p->precio,2) }}</td>
                <td class="p-2">{{ $p->stock }} (min {{ $p->stock_minimo }})</td>
                <td class="p-2">{{ $p->activo ? 'Si' : 'No' }}</td>
                <td class="p-2"><a href="{{ route('productos.edit',$p) }}">Editar</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
