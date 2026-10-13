<!DOCTYPE html>
<html lang="es" data-tema="{{ config('gym.tema') }}">
<head>
    @include('partials.cabecera')
    <title>Recibo {{ $pago->folio() }} · {{ config('gym.nombre') }}</title>
</head>
<body class="bg-slate-200 print:bg-white min-h-screen font-sans text-black p-6 print:p-0">

    <div class="max-w-md mx-auto bg-white border-2 border-black p-8 space-y-6">
        <header class="text-center space-y-1">
            <p class="titulo text-4xl">{{ config('gym.nombre') }}</p>
            <p class="text-sm uppercase tracking-wide">Recibo de pago</p>
        </header>

        <div class="border-y-2 border-dashed border-black py-4 space-y-1 text-sm">
            <p class="flex justify-between"><span>Folio</span><strong>{{ $pago->folio() }}</strong></p>
            <p class="flex justify-between"><span>Fecha</span><strong>{{ $pago->pagado_en->format('d/m/Y H:i') }}</strong></p>
            <p class="flex justify-between"><span>Socio</span><strong>{{ $pago->socio->nombre }} {{ $pago->socio->apellidos }}</strong></p>
            <p class="flex justify-between"><span>Código</span><strong>{{ $pago->socio->codigo }}</strong></p>
        </div>

        <div class="space-y-1 text-sm">
            <p class="uppercase text-xs tracking-wide">Concepto</p>
            <p class="font-semibold">{{ $pago->concepto() }}</p>
        </div>

        <div class="text-sm space-y-1">
            <p class="flex justify-between"><span>Método de pago</span><strong class="capitalize">{{ $pago->metodo }}</strong></p>
            @if ($pago->referencia)
                <p class="flex justify-between"><span>Referencia</span><strong>{{ $pago->referencia }}</strong></p>
            @endif
        </div>

        <div class="bg-black text-white p-4 flex items-center justify-between">
            <span class="uppercase text-sm">Total pagado</span>
            <span class="titulo text-4xl">${{ number_format($pago->monto, 2) }}</span>
        </div>

        <p class="text-center text-xs">Atendió: {{ $pago->usuario?->correo ?? '—' }}</p>
        <p class="text-center text-xs uppercase tracking-wide">Gracias por entrenar con nosotros</p>
    </div>

    <div class="max-w-md mx-auto mt-4 flex gap-3 print:hidden">
        <button onclick="window.print()"
                class="flex-1 bg-black text-white font-bold uppercase py-3 cursor-pointer hover:bg-slate-800">Imprimir</button>
        <button onclick="window.close()"
                class="flex-1 border-2 border-black font-bold uppercase py-3 cursor-pointer hover:bg-slate-300">Cerrar</button>
    </div>
</body>
</html>
