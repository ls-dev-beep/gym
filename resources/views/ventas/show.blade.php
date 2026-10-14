@extends('layouts.panel')
@section('titulo', 'Venta '.$venta->id)
@section('contenido')
    <h1 class="titulo text-5xl">Venta #{{ $venta->id }}</h1>
    <div class="franja"></div>
    <div class="bg-panel border-2 border-borde p-6 space-y-4">
        <p><strong>Socio:</strong> {{ $venta->socio->nombre ?? 'Mostrador' }}</p>
        <p><strong>Sucursal:</strong> {{ $venta->sucursal->nombre ?? '' }}</p>
        <p><strong>Fecha:</strong> {{ $venta->vendida_en }}</p>
        <table class="w-full text-left border-2 border-borde">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr><th class="px-5 py-3">Producto</th><th class="px-5 py-3">Cantidad</th><th class="px-5 py-3">Precio</th><th class="px-5 py-3">Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($venta->ventaDetalle as $d)
                    <tr class="border-b border-borde last:border-b-0">
                        <td class="px-5 py-3">{{ $d->producto->nombre }}</td>
                        <td class="px-5 py-3">{{ $d->cantidad }}</td>
                        <td class="px-5 py-3">${{ number_format($d->precio_unitario,2) }}</td>
                        <td class="px-5 py-3">${{ number_format($d->cantidad*$d->precio_unitario,2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="titulo text-3xl text-right">Total: ${{ number_format($venta->total,2) }}</p>
    </div>
@endsection