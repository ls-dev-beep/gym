<!DOCTYPE html>
<html lang="es" data-tema="{{ config('gym.tema') }}">
<head>
    @include('partials.cabecera')
    <title>Credencial {{ $socio->codigo }} · {{ config('gym.nombre') }}</title>
    <style>
        * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        @media print { @page { size: 85.6mm 54mm; margin: 0; } }
    </style>
</head>
<body class="bg-slate-200 print:bg-white min-h-screen flex flex-col items-center justify-center gap-5 p-6 print:p-0 print:block print:min-h-0">

    {{-- Tarjeta tamaño CR80 (85.6 x 54 mm) --}}
    <div class="w-[85.6mm] h-[54mm] bg-black text-white flex overflow-hidden">
        <div class="flex-1 min-w-0 p-[4mm] flex flex-col justify-between">
            <div>
                <p class="titulo text-[5.5mm] leading-none text-marca">{{ config('gym.nombre') }}</p>
                <div class="franja mt-[1.5mm]" style="height: 2mm"></div>
            </div>

            <div class="flex items-end gap-[3mm]">
                @if ($socio->foto_url)
                    <img src="{{ asset('storage/' . $socio->foto_url) }}" alt="" class="w-[17mm] h-[17mm] object-cover shrink-0">
                @else
                    <div class="w-[17mm] h-[17mm] bg-[#2a2a2a] titulo text-[8mm] flex items-center justify-center shrink-0">{{ mb_substr($socio->nombre, 0, 1) }}</div>
                @endif

                <div class="min-w-0">
                    <p class="titulo text-[4.6mm] leading-tight break-words">{{ $socio->nombre }} {{ $socio->apellidos }}</p>
                    <p class="titulo text-[4.2mm] text-marca">{{ $socio->codigo }}</p>
                </div>
            </div>
        </div>

        <div class="w-[34mm] aspect-square bg-white m-[3mm] p-[1mm] self-center shrink-0 [&>svg]:size-full">
            {!! $qr !!}
        </div>
    </div>

    <div class="flex gap-3 print:hidden">
        <button onclick="window.print()"
                class="bg-black text-white font-bold uppercase px-8 py-3 cursor-pointer hover:bg-slate-800">Imprimir</button>
        <button onclick="window.close()"
                class="border-2 border-black font-bold uppercase px-8 py-3 cursor-pointer hover:bg-slate-300">Cerrar</button>
    </div>
    <p class="text-sm text-slate-600 print:hidden">Tamaño tarjeta de crédito (85.6 × 54 mm). El QR contiene el código {{ $socio->codigo }}.</p>
</body>
</html>
