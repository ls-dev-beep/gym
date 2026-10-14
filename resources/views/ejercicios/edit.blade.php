@extends('layouts.panel')
@section('titulo', 'Editar ejercicio')
@section('contenido')
<form method="POST" action="{{ route('ejercicios.update',$ejercicio) }}" class="bg-panel border-2 border-borde p-6 space-y-6">
    @csrf @method('PUT')
    <div>
        <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Nombre *</label>
        <input name="nombre" value="{{ old('nombre',$ejercicio->nombre) }}" required class="campo">
    </div>
    <div>
        <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Grupo muscular</label>
        <input name="grupo_muscular" value="{{ old('grupo_muscular',$ejercicio->grupo_muscular) }}" class="campo">
    </div>
    <div>
        <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Descripcion</label>
        <textarea name="descripcion" class="campo">{{ old('descripcion',$ejercicio->descripcion) }}</textarea>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Guardar</button>
        <a href="{{ route('ejercicios.index') }}" class="titulo bg-fondo text-texto text-xl px-6 py-3 border-2 border-borde hover:brightness-110 transition">Cancelar</a>
    </div>
</form>
@endsection