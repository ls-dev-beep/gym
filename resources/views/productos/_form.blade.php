<form method="POST" action="{{ isset($producto->id) ? route('productos.update',$producto) : route('productos.store') }}" class="bg-panel border-2 border-borde p-6 space-y-6">
    @csrf
    @if(isset($producto->id)) @method('PUT') @endif

    <div class="grid gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="nombre" class="block text-xs font-semibold uppercase text-suave mb-1.5">Nombre *</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre',$producto->nombre) }}" required class="campo">
            @error('nombre') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="sku" class="block text-xs font-semibold uppercase text-suave mb-1.5">SKU</label>
            <input id="sku" name="sku" type="text" value="{{ old('sku',$producto->sku) }}" class="campo">
            @error('sku') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="precio" class="block text-xs font-semibold uppercase text-suave mb-1.5">Precio ($) *</label>
            <input id="precio" name="precio" type="number" step="0.01" min="0" value="{{ old('precio',$producto->precio) }}" required class="campo">
            @error('precio') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="costo" class="block text-xs font-semibold uppercase text-suave mb-1.5">Costo ($)</label>
            <input id="costo" name="costo" type="number" step="0.01" min="0" value="{{ old('costo',$producto->costo) }}" class="campo">
            @error('costo') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="stock" class="block text-xs font-semibold uppercase text-suave mb-1.5">Stock *</label>
            <input id="stock" name="stock" type="number" min="0" value="{{ old('stock',$producto->stock) }}" required class="campo">
            @error('stock') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="stock_minimo" class="block text-xs font-semibold uppercase text-suave mb-1.5">Stock minimo</label>
            <input id="stock_minimo" name="stock_minimo" type="number" min="0" value="{{ old('stock_minimo',$producto->stock_minimo) }}" class="campo">
            @error('stock_minimo') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
        </div>

        @if(auth()->user()->rol->nombre === 'administrador')
            <div>
                <label for="sucursal_id" class="block text-xs font-semibold uppercase text-suave mb-1.5">Sucursal *</label>
                <select id="sucursal_id" name="sucursal_id" required class="campo">
                    @foreach($sucursales as $s)
                        <option value="{{ $s->id }}" @selected(old('sucursal_id',$producto->sucursal_id ?? $sucursalUsuario)==$s->id)>{{ $s->nombre }}</option>
                    @endforeach
                </select>
                @error('sucursal_id') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
            </div>
        @endif

        <div class="flex items-end">
            <label class="flex items-center gap-3 font-semibold uppercase text-sm cursor-pointer">
                <input type="checkbox" name="activo" value="1" class="size-5 accent-marca" @checked(old('activo',$producto->activo ?? true))>
                Producto activo
            </label>
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Guardar</button>
        <a href="{{ route('productos.index') }}" class="titulo bg-fondo text-texto text-xl px-6 py-3 border-2 border-borde hover:brightness-110 transition">Cancelar</a>
    </div>
</form>