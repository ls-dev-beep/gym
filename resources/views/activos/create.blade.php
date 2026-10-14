@extends('layouts.panel')
@section('titulo', 'Nuevo activo')
@section('contenido')
<form method="POST" action="{{ route('activos.store') }}" class="bg-panel border-2 border-borde p-6 space-y-6">
    @csrf
    <div class="grid gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Nombre *</label>
            <input name="nombre" required class="campo">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Tipo</label>
            <input name="tipo" class="campo" placeholder="Maquinaria, mobiliario...">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Código</label>
            <input name="codigo" class="campo">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Estado *</label>
            <select name="estado" required class="campo">
                <option value="operativo">Operativo</option>
                <option value="mantenimiento">Mantenimiento</option>
                <option value="baja">Baja</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Fecha adquisición</label>
            <input type="date" name="fecha_adquisicion" class="campo">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Costo</label>
            <input type="number" step="0.01" name="costo" class="campo">
        </div>
        @if(auth()->user()->rol->nombre === 'administrador')
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Sucursal *</label>
                <select name="sucursal_id" required class="campo">
                    @foreach($sucursales as $s)
                        <option value="{{ $s->id }}" @selected($sucursalUsuario==$s->id)>{{ $s->nombre }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Notas</label>
            <textarea name="notas" class="campo"></textarea>
        </div>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Guardar</button>
        <a href="{{ route('activos.index') }}" class="titulo bg-fondo text-texto text-xl px-6 py-3 border-2 border-borde hover:brightness-110 transition">Cancelar</a>
    </div>
</form>
@endsection