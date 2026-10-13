<form method="POST" action="{{ $accion }}" class="bg-panel border-2 border-borde p-6 space-y-6" autocomplete="off">
    @csrf
    @if ($usuario->exists)
        @method('PUT')
    @endif

    <div class="grid gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="correo" class="block text-xs font-semibold uppercase text-suave mb-1.5">Correo *</label>
            <input id="correo" name="correo" type="email" required class="campo" value="{{ old('correo', $usuario->correo) }}">
            @error('correo') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="rol_id" class="block text-xs font-semibold uppercase text-suave mb-1.5">Rol *</label>
            <select id="rol_id" name="rol_id" class="campo" @disabled($esYo ?? false)>
                <option value="">Elige un rol…</option>
                @foreach ($roles as $rol)
                    <option value="{{ $rol->id }}" @selected((int) old('rol_id', $usuario->rol_id) === $rol->id)>{{ $rol->etiqueta() }}</option>
                @endforeach
            </select>
            @error('rol_id') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="sucursal_id" class="block text-xs font-semibold uppercase text-suave mb-1.5">Sucursal</label>
            <select id="sucursal_id" name="sucursal_id" class="campo">
                <option value="">Todas (solo para administradores)</option>
                @foreach ($sucursales as $sucursal)
                    <option value="{{ $sucursal->id }}" @selected((int) old('sucursal_id', $usuario->sucursal_id) === $sucursal->id)>{{ $sucursal->nombre }}</option>
                @endforeach
            </select>
            @error('sucursal_id') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold uppercase text-suave mb-1.5">
                Contraseña @if (! $usuario->exists) * @else <span class="normal-case">(déjala vacía para no cambiarla)</span> @endif
            </label>
            <input id="password" name="password" type="password" class="campo" autocomplete="new-password" @required(! $usuario->exists)>
            <p class="text-xs text-suave mt-1">Mínimo 8 caracteres, con letras y números.</p>
            @error('password') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold uppercase text-suave mb-1.5">Confirmar contraseña</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="campo" autocomplete="new-password">
        </div>

        <div class="md:col-span-2">
            <label class="flex items-center gap-3 font-semibold uppercase text-sm {{ ($esYo ?? false) ? 'opacity-60' : 'cursor-pointer' }}">
                <input type="checkbox" name="activo" value="1" class="size-5 accent-marca"
                       @checked(old('activo', $usuario->activo ?? true)) @disabled($esYo ?? false)>
                Cuenta activa
            </label>
            @if ($esYo ?? false)
                <p class="text-sm text-suave mt-2">Estás editando tu propia cuenta: no puedes cambiar tu rol ni desactivarte.</p>
            @endif
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit"
                class="titulo bg-marca text-sobre-marca text-xl px-8 py-3 hover:brightness-110 transition cursor-pointer">Guardar</button>
        <a href="{{ route('usuarios.index') }}"
           class="titulo border-2 border-borde text-suave text-xl px-8 py-3 hover:text-texto transition">Cancelar</a>
    </div>
</form>
