@extends('layouts.panel')

@section('titulo', 'Pagos')

@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Pagos</h1>
        <a href="{{ route('pagos.corte') }}"
           class="titulo border-2 border-marca text-marca text-xl px-6 py-3 hover:bg-marca hover:text-sobre-marca transition">Corte de caja</a>
    </div>

    <div class="franja"></div>

    <section class="grid gap-4 grid-cols-[repeat(auto-fit,minmax(220px,1fr))]">
        <div class="bg-marca text-sobre-marca p-5">
            <p class="text-sm font-bold uppercase">Cobrado (según filtros)</p>
            <p class="titulo text-5xl">${{ number_format($cobrado, 2) }}</p>
        </div>
        <div class="bg-panel border-2 border-borde p-5">
            <p class="text-sm font-semibold uppercase text-suave">Pendiente de cobro (según filtros)</p>
            <p class="titulo text-5xl text-peligro">${{ number_format($pendiente, 2) }}</p>
        </div>
    </section>

    <form method="GET" action="{{ route('pagos.index') }}" class="grid gap-3 md:grid-cols-[1fr_auto_auto_auto_auto_auto]">
        <input type="search" name="q" value="{{ $filtros['q'] }}" class="campo" placeholder="Socio por nombre o código">

        <select name="estado" class="campo w-auto">
            <option value="todos" @selected($filtros['estado'] === 'todos')>Todos los estados</option>
            <option value="pagado" @selected($filtros['estado'] === 'pagado')>Pagados</option>
            <option value="pendiente" @selected($filtros['estado'] === 'pendiente')>Pendientes</option>
            <option value="cancelado" @selected($filtros['estado'] === 'cancelado')>Cancelados</option>
            <option value="reembolsado" @selected($filtros['estado'] === 'reembolsado')>Reembolsados</option>
        </select>

        <select name="metodo" class="campo w-auto">
            <option value="">Todos los métodos</option>
            @foreach (['efectivo' => 'Efectivo', 'tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia', 'otro' => 'Otro'] as $valor => $texto)
                <option value="{{ $valor }}" @selected($filtros['metodo'] === $valor)>{{ $texto }}</option>
            @endforeach
        </select>

        <input type="date" name="desde" value="{{ $filtros['desde'] }}" class="campo w-auto" aria-label="Desde">
        <input type="date" name="hasta" value="{{ $filtros['hasta'] }}" class="campo w-auto" aria-label="Hasta">

        <button class="titulo border-2 border-marca text-marca px-6 text-lg hover:bg-marca hover:text-sobre-marca transition cursor-pointer">
            Filtrar
        </button>
    </form>
    @error('desde') <p class="text-sm text-peligro">{{ $message }}</p> @enderror
    @error('hasta') <p class="text-sm text-peligro">{{ $message }}</p> @enderror

    <div class="bg-panel border-2 border-borde overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                <tr>
                    <th class="px-5 py-3">Folio</th>
                    <th class="px-5 py-3">Fecha</th>
                    <th class="px-5 py-3">Socio</th>
                    <th class="px-5 py-3">Concepto</th>
                    <th class="px-5 py-3">Método</th>
                    <th class="px-5 py-3">Monto</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pagos as $p)
                    @php [$etiqueta, $clase] = $p->estadoVisible(); @endphp
                    <tr class="border-b border-borde last:border-b-0 hover:bg-fondo">
                        <td class="px-5 py-3 text-suave whitespace-nowrap">{{ $p->folio() }}</td>
                        <td class="px-5 py-3 text-suave whitespace-nowrap">{{ $p->pagado_en->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3">
                            <a href="{{ route('socios.show', $p->socio) }}" class="font-semibold hover:text-marca">
                                {{ $p->socio->apellidos }}, {{ $p->socio->nombre }}
                            </a>
                        </td>
                        <td class="px-5 py-3 text-suave">{{ $p->concepto() }}</td>
                        <td class="px-5 py-3 capitalize">{{ $p->metodo }}</td>
                        <td class="px-5 py-3 titulo text-xl">${{ number_format($p->monto, 2) }}</td>
                        <td class="px-5 py-3"><span class="titulo text-sm {{ $clase }}">{{ $etiqueta }}</span></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('pagos.show', $p) }}" class="text-sm font-semibold uppercase text-marca hover:underline">
                                {{ $p->estado === 'pendiente' ? 'Cobrar' : 'Ver' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-suave">No hay pagos con esos filtros.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="space-y-3">
        <p class="text-sm text-suave">{{ $pagos->total() }} {{ $pagos->total() === 1 ? 'pago' : 'pagos' }}</p>
        {{ $pagos->links('vendor.pagination.rudo') }}
    </div>
@endsection
