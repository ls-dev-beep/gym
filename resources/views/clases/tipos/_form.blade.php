<form method="POST" action="{{ $accion }}" class="bg-panel border-2 border-borde p-6 space-y-6">
    @csrf
    @if ($clase->exists)
        @method('PUT')
    @endif

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="nombre" class="block text-xs font-semibold uppercase text-suave mb-1.5">Nombre *</label>
            <input id="nombre" name="nombre" type="text" required class="campo" value="{{ old('nombre', $clase->nombre) }}"
                   placeholder="Ej. Spinning, Yoga, Funcional">
            @error('nombre') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="duracion_min" class="block text-xs font-semibold uppercase text-suave mb-1.5">Duración (minutos) *</label>
            <input id="duracion_min" name="duracion_min" type="number" min="5" max="300" required class="campo"
                   value="{{ old('duracion_min', $clase->duracion_min) }}">
            @error('duracion_min') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label for="descripcion" class="block text-xs font-semibold uppercase text-suave mb-1.5">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3" class="campo">{{ old('descripcion', $clase->descripcion) }}</textarea>
            @error('descripcion') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label class="flex items-center gap-3 font-semibold uppercase text-sm cursor-pointer">
                <input type="checkbox" name="activa" value="1" class="size-5 accent-marca" @checked(old('activa', $clase->activa ?? true))>
                Clase activa (se puede programar)
            </label>
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit"
                class="titulo bg-marca text-sobre-marca text-xl px-8 py-3 hover:brightness-110 transition cursor-pointer">Guardar</button>
        <a href="{{ route('clases.tipos.index') }}"
           class="titulo border-2 border-borde text-suave text-xl px-8 py-3 hover:text-texto transition">Cancelar</a>
    </div>
</form>
