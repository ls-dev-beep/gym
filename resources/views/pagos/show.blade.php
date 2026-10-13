@extends('layouts.panel')

@section('titulo', 'Pago ' . $pago->folio())

@section('contenido')
    @php [$etiqueta, $clase] = $pago->estadoVisible(); @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="titulo text-5xl">Pago {{ $pago->folio() }}</h1>
            <p class="titulo text-2xl {{ $clase }}">{{ $etiqueta }}</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('pagos.index') }}"
               class="titulo border-2 border-borde text-suave text-lg px-5 py-2 hover:text-texto transition">Volver</a>

            @if ($pago->estado === 'pagado')
                <a href="{{ route('pagos.recibo', $pago) }}" target="_blank"
                   class="titulo bg-marca text-sobre-marca text-lg px-5 py-2 hover:brightness-110 transition">Ver recibo</a>
            @endif
        </div>
    </div>

    <div class="franja"></div>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="bg-panel border-2 border-borde p-6 space-y-4">
            <div>
                <p class="text-xs uppercase text-suave">Monto</p>
                <p class="titulo text-6xl">${{ number_format($pago->monto, 2) }}</p>
            </div>

            <dl class="space-y-3">
                <div>
                    <dt class="text-xs uppercase text-suave">Socio</dt>
                    <dd><a href="{{ route('socios.show', $pago->socio) }}" class="font-semibold hover:text-marca">
                        {{ $pago->socio->nombre }} {{ $pago->socio->apellidos }}</a>
                        <span class="text-suave">· {{ $pago->socio->codigo }}</span></dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-suave">Concepto</dt>
                    <dd>{{ $pago->concepto() }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-suave">Método</dt>
                    <dd class="capitalize">{{ $pago->metodo }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-suave">Referencia</dt>
                    <dd>{{ $pago->referencia ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-suave">{{ $pago->estado === 'pendiente' ? 'Generado' : 'Fecha' }}</dt>
                    <dd>{{ $pago->pagado_en->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-suave">Registrado por</dt>
                    <dd>{{ $pago->usuario?->correo ?? '—' }}</dd>
                </div>
                @if ($pago->notas)
                    <div>
                        <dt class="text-xs uppercase text-suave">Notas</dt>
                        <dd>{{ $pago->notas }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <div class="space-y-6">
            @if ($pago->estado === 'pendiente')
                <section class="bg-panel border-2 border-marca p-6 space-y-4">
                    <h2 class="titulo text-2xl">Registrar cobro</h2>

                    <form method="POST" action="{{ route('pagos.cobrar', $pago) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="metodo" class="block text-xs font-semibold uppercase text-suave mb-1.5">Método de pago *</label>
                            <select id="metodo" name="metodo" class="campo" required>
                                @foreach (['efectivo' => 'Efectivo', 'tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia', 'otro' => 'Otro'] as $valor => $texto)
                                    <option value="{{ $valor }}" @selected(old('metodo', $pago->metodo) === $valor)>{{ $texto }}</option>
                                @endforeach
                            </select>
                            @error('metodo') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="referencia" class="block text-xs font-semibold uppercase text-suave mb-1.5">Referencia (opcional)</label>
                            <input id="referencia" name="referencia" type="text" maxlength="100" class="campo"
                                   value="{{ old('referencia', $pago->referencia) }}">
                            @error('referencia') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
                        </div>
                        <button class="titulo bg-marca text-sobre-marca text-xl px-8 py-3 hover:brightness-110 transition cursor-pointer">
                            Cobrar ${{ number_format($pago->monto, 2) }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('pagos.cancelar', $pago) }}"
                          onsubmit="return confirm('¿Cancelar este adeudo?')">
                        @csrf
                        @method('PATCH')
                        <button class="text-sm font-semibold uppercase text-suave hover:text-peligro cursor-pointer">Cancelar adeudo</button>
                    </form>
                </section>
            @endif

            @if ($pago->estado === 'pagado' && auth()->user()->rol->nombre === 'administrador')
                <section class="bg-panel border-2 border-borde p-6 space-y-4">
                    <h2 class="titulo text-2xl">Reembolso</h2>
                    <p class="text-sm text-suave">Marca el pago como reembolsado. No modifica la membresía asociada.</p>

                    <form method="POST" action="{{ route('pagos.reembolsar', $pago) }}" class="space-y-4"
                          onsubmit="return confirm('¿Marcar este pago como reembolsado?')">
                        @csrf
                        <div>
                            <label for="motivo" class="block text-xs font-semibold uppercase text-suave mb-1.5">Motivo *</label>
                            <input id="motivo" name="motivo" type="text" maxlength="150" class="campo" required value="{{ old('motivo') }}">
                            @error('motivo') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
                        </div>
                        <button class="titulo border-2 border-peligro text-peligro text-lg px-6 py-2 hover:bg-peligro hover:text-white transition cursor-pointer">
                            Reembolsar
                        </button>
                    </form>
                </section>
            @endif
        </div>
    </div>
@endsection
