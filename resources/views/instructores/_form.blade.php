<form method="POST" action="{{ $accion }}" class="bg-panel border-2 border-borde p-6 space-y-6">
    @csrf
    @if ($instructor->exists)
        @method('PUT')
    @endif

    <div class="grid gap-5 md:grid-cols-2">
        @foreach ([
            'nombre' => ['Nombre', 'text', true],
            'apellidos' => ['Apellidos', 'text', true],
            'telefono' => ['Teléfono', 'tel', false],
            'especialidad' => ['Especialidad', 'text', false],
        ] as $campo => [$etiqueta, $tipo, $obligatorio])
            <div>
                <label for="{{ $campo }}" class="block text-xs font-semibold uppercase text-suave mb-1.5">
                    {{ $etiqueta }}@if ($obligatorio) *@endif
                </label>
                <input id="{{ $campo }}" name="{{ $campo }}" type="{{ $tipo }}" class="campo"
                       value="{{ old($campo, $instructor->{$campo}) }}" @required($obligatorio)
                       @if ($campo === 'especialidad') placeholder="Ej. Spinning, Yoga, Funcional" @endif>
                @error($campo) <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
            </div>
        @endforeach

        <div>
            <label for="sucursal_id" class="block text-xs font-semibold uppercase text-suave mb-1.5">Sucursal *</label>
            <select id="sucursal_id" name="sucursal_id" class="campo" required>
                @foreach ($sucursales as $sucursal)
                    <option value="{{ $sucursal->id }}"
                        @selected((int) old('sucursal_id', $instructor->sucursal_id ?? $sucursales->first()?->id) === $sucursal->id)>
                        {{ $sucursal->nombre }}
                    </option>
                @endforeach
            </select>
            @error('sucursal_id') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="usuario_id" class="block text-xs font-semibold uppercase text-suave mb-1.5">Cuenta de acceso (opcional)</label>
            <select id="usuario_id" name="usuario_id" class="campo">
                <option value="">Sin cuenta</option>
                @foreach ($cuentas as $cuenta)
                    <option value="{{ $cuenta->id }}" @selected((int) old('usuario_id', $instructor->usuario_id) === $cuenta->id)>{{ $cuenta->correo }}</option>
                @endforeach
            </select>
            <p class="text-xs text-suave mt-1">Solo aparecen usuarios con rol Entrenador que no estén vinculados a otro instructor.</p>
            @error('usuario_id') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label class="flex items-center gap-3 font-semibold uppercase text-sm cursor-pointer">
                <input type="checkbox" name="activo" value="1" class="size-5 accent-marca"
                       @checked(old('activo', $instructor->activo ?? true))>
                Instructor activo
            </label>
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit"
                class="titulo bg-marca text-sobre-marca text-xl px-8 py-3 hover:brightness-110 transition cursor-pointer">Guardar</button>
        <a href="{{ route('instructores.index') }}"
           class="titulo border-2 border-borde text-suave text-xl px-8 py-3 hover:text-texto transition">Cancelar</a>
    </div>
</form>
