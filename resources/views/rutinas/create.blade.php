@extends('layouts.panel')
@section('titulo', 'Nueva rutina')
@section('contenido')
<form method="POST" action="{{ route('rutinas.store') }}" class="bg-panel border-2 border-borde p-6 space-y-6">
    @csrf
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Socio *</label>
            <select name="socio_id" required class="campo">
                @foreach($socios as $s)
                    <option value="{{ $s->id }}">{{ $s->nombre }} {{ $s->apellidos }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Instructor</label>
            <select name="instructor_id" class="campo">
                <option value="">Sin instructor</option>
                @foreach($instructores as $i)
                    <option value="{{ $i->id }}">{{ $i->nombre }} {{ $i->apellidos }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Nombre *</label>
            <input name="nombre" value="{{ old('nombre') }}" required class="campo">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Objetivo</label>
            <input name="objetivo" value="{{ old('objetivo') }}" class="campo">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Fecha inicio *</label>
            <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $rutina->fecha_inicio) }}" required class="campo">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Fecha fin</label>
            <input type="date" name="fecha_fin" value="{{ old('fecha_fin') }}" class="campo">
        </div>
        <div class="flex items-end">
            <label class="flex items-center gap-3 font-semibold uppercase text-sm cursor-pointer">
                <input type="checkbox" name="activa" value="1" class="size-5 accent-marca" @checked(old('activa', true))> Activa
            </label>
        </div>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Guardar</button>
        <a href="{{ route('rutinas.index') }}" class="titulo bg-fondo text-texto text-xl px-6 py-3 border-2 border-borde hover:brightness-110 transition">Cancelar</a>
    </div>
</form>
@endsection