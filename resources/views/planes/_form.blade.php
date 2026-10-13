<form method="POST" action="{{ $accion }}" class="bg-panel border-2 border-borde p-6 space-y-6">
    @csrf
    @if ($plan->exists)
        @method('PUT')
    @endif

    <div class="grid gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="nombre" class="block text-xs font-semibold uppercase text-suave mb-1.5">Nombre *</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $plan->nombre) }}" required class="campo"
                   placeholder="Ej. Mensual, Trimestral, Anual">
            @error('nombre') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="duracion_dias" class="block text-xs font-semibold uppercase text-suave mb-1.5">Duración (días) *</label>
            <input id="duracion_dias" name="duracion_dias" type="number" min="1" max="3650"
                   value="{{ old('duracion_dias', $plan->duracion_dias) }}" required class="campo">
            @error('duracion_dias') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="precio" class="block text-xs font-semibold uppercase text-suave mb-1.5">Precio ($) *</label>
            <input id="precio" name="precio" type="number" step="0.01" min="0"
                   value="{{ old('precio', $plan->precio) }}" required class="campo">
            @error('precio') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="max_congelamientos" class="block text-xs font-semibold uppercase text-suave mb-1.5">Congelamientos permitidos</label>
            <input id="max_congelamientos" name="max_congelamientos" type="number" min="0" max="10"
                   value="{{ old('max_congelamientos', $plan->max_congelamientos ?? 0) }}" class="campo">
            @error('max_congelamientos') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-end">
            <label class="flex items-center gap-3 font-semibold uppercase text-sm cursor-pointer">
                <input type="checkbox" name="activo" value="1" class="size-5 accent-marca"
                       @checked(old('activo', $plan->activo ?? true))>
                Plan activo (disponible para asignar)
            </label>
        </div>

        <div class="md:col-span-2">
            <label for="descripcion" class="block text-xs font-semibold uppercase text-suave mb-1.5">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3" class="campo">{{ old('descripcion', $plan->descripcion) }}</textarea>
            @error('descripcion') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit"
                class="titulo bg-marca text-sobre-marca text-xl px-8 py-3 hover:brightness-110 transition cursor-pointer">Guardar</button>
        <a href="{{ route('planes.index') }}"
           class="titulo border-2 border-borde text-suave text-xl px-8 py-3 hover:text-texto transition">Cancelar</a>
    </div>
</form>
