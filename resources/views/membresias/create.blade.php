@extends('layouts.panel')

@section('titulo', 'Nueva membresía')

@section('contenido')
    <h1 class="titulo text-5xl">Nueva membresía</h1>
    <p class="text-suave -mt-4">{{ $socio->codigo }} · {{ $socio->nombre }} {{ $socio->apellidos }}</p>
    <div class="franja"></div>

    @if ($vigente)
        <div class="bg-panel border-2 border-marca px-5 py-3">
            Este socio tiene una membresía vigente hasta el <strong>{{ $vigente->fecha_fin->format('d/m/Y') }}</strong>.
            La nueva empieza al día siguiente (renovación).
        </div>
    @endif

    <form method="POST" action="{{ route('membresias.store', $socio) }}" class="bg-panel border-2 border-borde p-6 space-y-6">
        @csrf

        <div class="grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="plan_id" class="block text-xs font-semibold uppercase text-suave mb-1.5">Plan *</label>
                <select id="plan_id" name="plan_id" class="campo" required>
                    <option value="">Elige un plan…</option>
                    @foreach ($planes as $plan)
                        <option value="{{ $plan->id }}" @selected((int) old('plan_id') === $plan->id)>
                            {{ $plan->nombre }} · {{ $plan->duracion_dias }} días · ${{ number_format($plan->precio, 2) }}
                        </option>
                    @endforeach
                </select>
                @error('plan_id') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="fecha_inicio" class="block text-xs font-semibold uppercase text-suave mb-1.5">Fecha de inicio *</label>
                <input id="fecha_inicio" name="fecha_inicio" type="date" class="campo" required
                       value="{{ old('fecha_inicio', $inicio->toDateString()) }}">
                @error('fecha_inicio') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="descuento" class="block text-xs font-semibold uppercase text-suave mb-1.5">Descuento ($)</label>
                <input id="descuento" name="descuento" type="number" step="0.01" min="0" class="campo"
                       value="{{ old('descuento', 0) }}">
                @error('descuento') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cobro" class="block text-xs font-semibold uppercase text-suave mb-1.5">Cobro *</label>
                <select id="cobro" name="cobro" class="campo" required>
                    <option value="pagado" @selected(old('cobro', 'pagado') === 'pagado')>Cobrar ahora</option>
                    <option value="pendiente" @selected(old('cobro') === 'pendiente')>Dejar como adeudo (pendiente)</option>
                </select>
                @error('cobro') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="metodo" class="block text-xs font-semibold uppercase text-suave mb-1.5">Método de pago</label>
                <select id="metodo" name="metodo" class="campo">
                    @foreach (['efectivo' => 'Efectivo', 'tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia', 'otro' => 'Otro'] as $valor => $texto)
                        <option value="{{ $valor }}" @selected(old('metodo', 'efectivo') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
                @error('metodo') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="referencia" class="block text-xs font-semibold uppercase text-suave mb-1.5">Referencia (opcional)</label>
                <input id="referencia" name="referencia" type="text" maxlength="100" class="campo"
                       value="{{ old('referencia') }}" placeholder="Folio de terminal, número de transferencia…">
                @error('referencia') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit"
                    class="titulo bg-marca text-sobre-marca text-xl px-8 py-3 hover:brightness-110 transition cursor-pointer">Asignar membresía</button>
            <a href="{{ route('socios.show', $socio) }}"
               class="titulo border-2 border-borde text-suave text-xl px-8 py-3 hover:text-texto transition">Cancelar</a>
        </div>
    </form>
@endsection
