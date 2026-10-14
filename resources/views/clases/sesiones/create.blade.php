@extends('layouts.panel')

@section('titulo', 'Programar sesión')

@section('contenido')
    <h1 class="titulo text-5xl">Programar sesión</h1>
    <div class="franja"></div>

    @if ($clases->isEmpty() || $instructores->isEmpty())
        <div class="bg-panel border-2 border-marca px-5 py-4 space-y-2">
            <p class="font-semibold">Antes de programar necesitas:</p>
            <ul class="list-disc pl-6 text-suave">
                @if ($clases->isEmpty())
                    <li>Al menos un <strong>tipo de clase</strong> activo
                        @if (auth()->user()->rol->nombre === 'administrador')
                            (<a href="{{ route('clases.tipos.create') }}" class="text-marca underline">crear uno</a>)
                        @else
                            (pídele al administrador que lo cree)
                        @endif
                    </li>
                @endif
                @if ($instructores->isEmpty())
                    <li>Al menos un <strong>instructor</strong> activo (pídele al administrador que lo registre)</li>
                @endif
            </ul>
        </div>
    @else
        <form method="POST" action="{{ route('clases.sesiones.store') }}" class="bg-panel border-2 border-borde p-6 space-y-6">
            @csrf

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="clase_id" class="block text-xs font-semibold uppercase text-suave mb-1.5">Clase *</label>
                    <select id="clase_id" name="clase_id" class="campo" required>
                        <option value="">Elige una clase…</option>
                        @foreach ($clases as $clase)
                            <option value="{{ $clase->id }}" @selected((int) old('clase_id') === $clase->id)>{{ $clase->nombre }} · {{ $clase->duracion_min }} min</option>
                        @endforeach
                    </select>
                    @error('clase_id') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="instructor_id" class="block text-xs font-semibold uppercase text-suave mb-1.5">Instructor *</label>
                    <select id="instructor_id" name="instructor_id" class="campo" required>
                        <option value="">Elige un instructor…</option>
                        @foreach ($instructores as $i)
                            <option value="{{ $i->id }}" @selected((int) old('instructor_id') === $i->id)>
                                {{ $i->nombre }} {{ $i->apellidos }} · {{ $i->sucursal?->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('instructor_id') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
                </div>

                @if ($puedeElegirSucursal)
                    <div>
                        <label for="sucursal_id" class="block text-xs font-semibold uppercase text-suave mb-1.5">Sucursal *</label>
                        <select id="sucursal_id" name="sucursal_id" class="campo" required>
                            @foreach ($sucursales as $sucursal)
                                <option value="{{ $sucursal->id }}" @selected((int) old('sucursal_id', $sucursales->first()?->id) === $sucursal->id)>{{ $sucursal->nombre }}</option>
                            @endforeach
                        </select>
                        @error('sucursal_id') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div>
                    <label for="cupo_maximo" class="block text-xs font-semibold uppercase text-suave mb-1.5">Cupo máximo *</label>
                    <input id="cupo_maximo" name="cupo_maximo" type="number" min="1" max="500" required class="campo"
                           value="{{ old('cupo_maximo', 15) }}">
                    @error('cupo_maximo') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="fecha" class="block text-xs font-semibold uppercase text-suave mb-1.5">Fecha *</label>
                    <input id="fecha" name="fecha" type="date" required class="campo" value="{{ old('fecha', today()->toDateString()) }}">
                    @error('fecha') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="hora" class="block text-xs font-semibold uppercase text-suave mb-1.5">Hora de inicio *</label>
                    <input id="hora" name="hora" type="time" required class="campo" value="{{ old('hora', '18:00') }}">
                    @error('hora') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="repetir_semanas" class="block text-xs font-semibold uppercase text-suave mb-1.5">Repetir cada semana durante…</label>
                    <select id="repetir_semanas" name="repetir_semanas" class="campo">
                        <option value="0" @selected((int) old('repetir_semanas', 0) === 0)>No repetir (solo esta sesión)</option>
                        @foreach ([3, 7, 11] as $n)
                            <option value="{{ $n }}" @selected((int) old('repetir_semanas') === $n)>{{ $n }} semanas más ({{ $n + 1 }} sesiones en total)</option>
                        @endforeach
                    </select>
                    @error('repetir_semanas') <p class="text-sm text-peligro mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit"
                        class="titulo bg-marca text-sobre-marca text-xl px-8 py-3 hover:brightness-110 transition cursor-pointer">Programar</button>
                <a href="{{ route('clases.index') }}"
                   class="titulo border-2 border-borde text-suave text-xl px-8 py-3 hover:text-texto transition">Cancelar</a>
            </div>
        </form>
    @endif
@endsection
