@extends('layouts.panel')
@section('titulo', 'Nueva rutina')
@section('contenido')
<form method="POST" action="{{ route('rutinas.store') }}" class="bg-panel border-2 border-borde p-6 space-y-6">
    @csrf
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Instructor</label>
            <select name="instructor_id" class="campo">
                <option value="">Sin instructor</option>
                @foreach($instructores as $i)
                    <option value="{{ $i->id }}" @selected(old('instructor_id') == $i->id)>{{ $i->nombre }} {{ $i->apellidos }}</option>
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

        {{-- Constructor de ejercicios: se agregan al contenido y solo se guardan al enviar el formulario --}}
        <div class="md:col-span-2 border-2 border-borde bg-fondo p-5 space-y-4">
            <div class="titulo text-2xl">Agregar ejercicios</div>
            <div class="grid gap-3 md:grid-cols-12 items-end">
                <div class="md:col-span-5">
                    <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Ejercicio</label>
                    <select id="sel-ejercicio" class="campo w-full">
                        <option value="">Selecciona un ejercicio</option>
                        @foreach($ejercicios as $e)
                            <option value="{{ $e->id }}">{{ $e->nombre }}@if($e->grupo_muscular) ({{ $e->grupo_muscular }})@endif</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Series</label>
                    <input type="number" id="inp-series" min="1" max="255" class="campo w-full" placeholder="3">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Repeticiones</label>
                    <input type="text" id="inp-reps" maxlength="20" class="campo w-full" placeholder="10-12">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Descanso (seg)</label>
                    <input type="number" id="inp-descanso" min="0" class="campo w-full" placeholder="60">
                </div>
                <div class="md:col-span-1">
                    <button type="button" id="btn-agregar" class="w-full titulo bg-marca text-sobre-marca text-lg px-3 py-2.5 hover:brightness-110 transition" title="Agregar a la rutina">+</button>
                </div>
            </div>
            <div id="aviso-ejercicio" class="hidden text-sm font-semibold text-peligro"></div>
            <div id="lista-ejercicios" class="space-y-2"></div>
            <div id="ejercicios-inputs"></div>
            <p class="text-xs text-suave">Los ejercicios agregados aparecen abajo en el contenido. Aún no se guardan: la rutina se registra al pulsar «Guardar».</p>
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Contenido de la rutina (puedes editarlo libremente)</label>
            <textarea name="contenido" id="contenido" rows="8" class="campo">{{ old('contenido') }}</textarea>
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

<script>
(function () {
    const ejerciciosDb = @json($ejercicios->mapWithKeys(fn ($e) => [$e->id => $e->nombre]));
    const iniciales = @json(old('ejercicios', []));

    const sel = document.getElementById('sel-ejercicio');
    const inpSeries = document.getElementById('inp-series');
    const inpReps = document.getElementById('inp-reps');
    const inpDescanso = document.getElementById('inp-descanso');
    const btnAgregar = document.getElementById('btn-agregar');
    const lista = document.getElementById('lista-ejercicios');
    const inputs = document.getElementById('ejercicios-inputs');
    const textarea = document.getElementById('contenido');
    const aviso = document.getElementById('aviso-ejercicio');

    let items = [];
    let seq = 0;

    function lineFor(nombre, series, reps, descanso) {
        let detalle = '';
        if (series !== '' && series != null) detalle += series + ' series';
        if (reps !== '' && reps != null) detalle += (detalle ? ' x ' : '') + reps + ' reps';
        if (descanso !== '' && descanso != null) detalle += (detalle ? ' ' : '') + '(descanso ' + descanso + 's)';
        return '- ' + nombre + (detalle ? ' — ' + detalle : '');
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function renderLista() {
        lista.innerHTML = '';
        items.forEach(function (it) {
            const row = document.createElement('div');
            row.className = 'flex flex-wrap items-center justify-between gap-3 border-2 border-borde bg-panel px-4 py-2.5';
            row.innerHTML = '<span class="text-sm">' + escapeHtml(it.linea.replace(/^- /, '')) + '</span>';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = 'Quitar';
            btn.className = 'text-xs font-bold uppercase text-peligro hover:underline cursor-pointer';
            btn.addEventListener('click', function () { quitar(it.key); });
            row.appendChild(btn);
            lista.appendChild(row);
        });
    }

    function renderInputs() {
        inputs.innerHTML = '';
        items.forEach(function (it, i) {
            [['ejercicio_id', it.ejercicio_id], ['series', it.series], ['repeticiones', it.repeticiones], ['descanso_seg', it.descanso_seg]].forEach(function (par) {
                if (par[0] !== 'ejercicio_id' && par[1] === '') return; // no enviar campos vacios
                const h = document.createElement('input');
                h.type = 'hidden';
                h.name = 'ejercicios[' + i + '][' + par[0] + ']';
                h.value = par[1];
                inputs.appendChild(h);
            });
        });
    }

    function quitar(key) {
        const idx = items.findIndex(function (it) { return it.key === key; });
        if (idx < 0) return;
        const item = items[idx];
        const lineas = textarea.value.split('\n');
        const pos = lineas.indexOf(item.linea);
        if (pos > -1) lineas.splice(pos, 1);
        textarea.value = lineas.join('\n');
        items.splice(idx, 1);
        renderLista();
        renderInputs();
    }

    btnAgregar.addEventListener('click', function () {
        aviso.classList.add('hidden');
        const id = sel.value;
        if (!id) {
            aviso.textContent = 'Selecciona un ejercicio de la lista.';
            aviso.classList.remove('hidden');
            return;
        }
        const nombre = ejerciciosDb[id] || 'Ejercicio';
        const series = inpSeries.value.trim();
        const reps = inpReps.value.trim();
        const descanso = inpDescanso.value.trim();
        const linea = lineFor(nombre, series, reps, descanso);

        items.push({ key: ++seq, ejercicio_id: id, series: series, repeticiones: reps, descanso_seg: descanso, linea: linea });

        const actual = textarea.value.replace(/\s+$/, '');
        textarea.value = (actual ? actual + '\n' : '') + linea;

        sel.value = '';
        inpSeries.value = '';
        inpReps.value = '';
        inpDescanso.value = '';
        renderLista();
        renderInputs();
    });

    // Al volver con errores de validación se reconstruye la lista desde los datos previos
    (Array.isArray(iniciales) ? iniciales : Object.values(iniciales || {})).forEach(function (e) {
        if (!e || !e.ejercicio_id || !ejerciciosDb[e.ejercicio_id]) return;
        const series = e.series != null ? String(e.series) : '';
        const reps = e.repeticiones != null ? String(e.repeticiones) : '';
        const descanso = e.descanso_seg != null ? String(e.descanso_seg) : '';
        items.push({ key: ++seq, ejercicio_id: String(e.ejercicio_id), series: series, repeticiones: reps, descanso_seg: descanso, linea: lineFor(ejerciciosDb[e.ejercicio_id], series, reps, descanso) });
    });

    renderLista();
    renderInputs();
})();
</script>
@endsection
