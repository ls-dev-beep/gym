<form method="POST" action="{{ isset($producto->id) ? route('productos.update',$producto) : route('productos.store') }}" class="space-y-3">
@csrf
@if(isset($producto->id)) @method('PUT') @endif
<div><label>Nombre</label><input name="nombre" value="{{ old('nombre',$producto->nombre) }}" class="border p-2 w-full"></div>
<div><label>SKU</label><input name="sku" value="{{ old('sku',$producto->sku) }}" class="border p-2 w-full"></div>
<div><label>Precio</label><input name="precio" type="number" step="0.01" value="{{ old('precio',$producto->precio) }}" class="border p-2 w-full"></div>
<div><label>Costo</label><input name="costo" type="number" step="0.01" value="{{ old('costo',$producto->costo) }}" class="border p-2 w-full"></div>
<div><label>Stock</label><input name="stock" type="number" value="{{ old('stock',$producto->stock) }}" class="border p-2 w-full"></div>
<div><label>Stock minimo</label><input name="stock_minimo" type="number" value="{{ old('stock_minimo',$producto->stock_minimo) }}" class="border p-2 w-full"></div>
@if(auth()->user()->rol->nombre === 'administrador')
<div>
<label>Sucursal</label>
<select name="sucursal_id" class="border p-2 w-full">
@foreach($sucursales as $s)
<option value="{{ $s->id }}" @selected(old('sucursal_id',$producto->sucursal_id ?? $sucursalUsuario)==$s->id)>{{ $s->nombre }}</option>
@endforeach
</select>
</div>
@endif
<div><label><input type="checkbox" name="activo" value="1" @checked(old('activo',$producto->activo))> Activo</label></div>
<button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Guardar</button>
</form>