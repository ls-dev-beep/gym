@php
    $campos = [
        'nombre'              => ['Nombre', 'text', true],
        'apellidos'           => ['Apellidos', 'text', true],
        'fecha_nacimiento'    => ['Fecha de nacimiento', 'date', false],
        'telefono'            => ['Teléfono', 'tel', false],
        'correo'              => ['Correo', 'email', false],
        'contacto_emergencia' => ['Contacto de emergencia', 'text', false],
        'telefono_emergencia' => ['Teléfono de emergencia', 'tel', false],
    ];
@endphp

<form method="POST" action="{{ $accion }}" enctype="multipart/form-data"
      class="bg-panel border-2 border-borde p-6 space-y-6">
    @csrf
    @if ($socio->exists)
        @method('PUT')
    @endif

    <div class="grid gap-5 md:grid-cols-2">
        @foreach ($campos as $nombre => [$etiqueta, $tipo, $obligatorio])
            <div>
                <label for="{{ $nombre }}" class="block text-xs font-semibold uppercase text-suave mb-1.5">
                    {{ $etiqueta }}@if ($obligatorio) *@endif
                </label>
                <input id="{{ $nombre }}" name="{{ $nombre }}" type="{{ $tipo }}" class="campo"
                       value="{{ old($nombre, $tipo === 'date' ? $socio->fecha_nacimiento?->format('Y-m-d') : $socio->{$nombre}) }}"
                       @required($obligatorio)>
                @error($nombre)
                    <p class="text-sm text-peligro mt-1.5">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <div>
            <label for="sexo" class="block text-xs font-semibold uppercase text-suave mb-1.5">Sexo</label>
            <select id="sexo" name="sexo" class="campo">
                <option value="">—</option>
                @foreach (['Masculino', 'Femenino', 'Otro'] as $opcion)
                    <option value="{{ $opcion }}" @selected(old('sexo', $socio->sexo) === $opcion)>{{ $opcion }}</option>
                @endforeach
            </select>
            @error('sexo')
                <p class="text-sm text-peligro mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        @if ($puedeElegirSucursal)
            <div>
                <label for="sucursal_id" class="block text-xs font-semibold uppercase text-suave mb-1.5">Sucursal *</label>
                <select id="sucursal_id" name="sucursal_id" class="campo" required>
                    @foreach ($sucursales as $sucursal)
                        <option value="{{ $sucursal->id }}"
                            @selected((int) old('sucursal_id', $socio->sucursal_id ?? $sucursales->first()?->id) === $sucursal->id)>
                            {{ $sucursal->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('sucursal_id')
                    <p class="text-sm text-peligro mt-1.5">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <div class="md:col-span-2">
            <label for="foto" class="block text-xs font-semibold uppercase text-suave mb-1.5">Foto (máx. 2 MB)</label>
            @if ($socio->foto_url)
                <img src="{{ asset('storage/' . $socio->foto_url) }}" alt="" class="size-20 object-cover mb-3">
            @endif
            <input id="foto" name="foto" type="file" accept="image/*" class="campo">
            @error('foto')
                <p class="text-sm text-peligro mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="observaciones" class="block text-xs font-semibold uppercase text-suave mb-1.5">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="4" class="campo">{{ old('observaciones', $socio->observaciones) }}</textarea>
            @error('observaciones')
                <p class="text-sm text-peligro mt-1.5">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit"
                class="titulo bg-marca text-sobre-marca text-xl px-8 py-3 hover:brightness-110 transition cursor-pointer">
            Guardar
        </button>
        <a href="{{ $socio->exists ? route('socios.show', $socio) : route('socios.index') }}"
           class="titulo border-2 border-borde text-suave text-xl px-8 py-3 hover:text-texto transition">Cancelar</a>
    </div>
</form>
