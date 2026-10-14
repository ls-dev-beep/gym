@extends('layouts.panel')
@section('titulo', 'Nueva venta')
@section('contenido')
    <h1 class="titulo text-5xl">Nueva venta</h1>
    <div class="franja"></div>
    <form method="POST" action="{{ route('ventas.store') }}" class="bg-panel border-2 border-borde p-6 space-y-6" id="venta-form">
        @csrf
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Socio (opcional)</label>
                <select name="socio_id" class="campo">
                    <option value="">Mostrador</option>
                    @foreach($socios as $s)
                        <option value="{{ $s->id }}">{{ $s->nombre }} {{ $s->apellidos }}</option>
                    @endforeach
                </select>
            </div>
            @if(auth()->user()->rol->nombre === 'administrador')
                <div>
                    <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Sucursal *</label>
                    <select name="sucursal_id" required class="campo">
                        @foreach($sucursales as $s)
                            <option value="{{ $s->id }}" @selected(($sucursalUsuario)==$s->id)>{{ $s->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>

        <div>
            <h2 class="titulo text-2xl mb-2">Productos</h2>
            <table class="w-full text-left border-2 border-borde" id="items-table">
                <thead class="text-xs uppercase text-suave border-b-2 border-borde">
                    <tr><th class="px-5 py-3">Producto</th><th class="px-5 py-3">Cantidad</th><th class="px-5 py-3"></th></tr>
                </thead>
                <tbody id="items-body">
                    <tr class="item-row">
                        <td class="px-5 py-3">
                            <select name="items[0][producto_id]" required class="campo">
                                @foreach($productos as $p)
                                    <option value="{{ $p->id }}">{{ $p->nombre }} (stock {{ $p->stock }})</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-5 py-3"><input type="number" name="items[0][cantidad]" min="1" value="1" required class="campo"></td>
                        <td class="px-5 py-3"><button type="button" class="remove-row text-peligro">Quitar</button></td>
                    </tr>
                </tbody>
            </table>
            <button type="button" id="add-row" class="mt-3 titulo bg-fondo text-texto text-xl px-4 py-2 border-2 border-borde hover:brightness-110 transition">+ Agregar producto</button>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Registrar venta</button>
            <a href="{{ route('ventas.index') }}" class="titulo bg-fondo text-texto text-xl px-6 py-3 border-2 border-borde hover:brightness-110 transition">Cancelar</a>
        </div>
    </form>

    <script>
        let idx = 1;
        const productosHtml = `{!! collect($productos)->map(fn($p) => '<option value="'.$p->id.'">'.$p->nombre.' (stock '.$p->stock.')</option>')->implode('') !!}`;
        document.getElementById('add-row').addEventListener('click', () => {
            const tr = document.createElement('tr');
            tr.className = 'item-row';
            tr.innerHTML = `<td class="px-5 py-3"><select name="items[${idx}][producto_id]" required class="campo">${productosHtml}</select></td>
                <td class="px-5 py-3"><input type="number" name="items[${idx}][cantidad]" min="1" value="1" required class="campo"></td>
                <td class="px-5 py-3"><button type="button" class="remove-row text-peligro">Quitar</button></td>`;
            document.getElementById('items-body').appendChild(tr);
            idx++;
        });
        document.getElementById('items-body').addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-row')) {
                const rows = document.querySelectorAll('.item-row');
                if (rows.length > 1) e.target.closest('tr').remove();
            }
        });
    </script>
@endsection