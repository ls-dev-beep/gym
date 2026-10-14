@extends('layouts.panel')
@section('titulo', 'Imágenes landing')
@section('contenido')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="titulo text-5xl">Imágenes del landing</h1>
    </div>
    <div class="franja"></div>
    @if(session('ok'))<div class="mb-4 p-3 bg-panel border-2 border-borde text-marca">{{ session('ok') }}</div>@endif

    <form method="POST" action="{{ route('landing_settings.update') }}" class="bg-panel border-2 border-borde p-6 space-y-4 mb-6">
        @csrf @method('PATCH')
        <h2 class="titulo text-2xl">Textos del landing</h2>
        <div>
            <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Tema de color</label>
            <select name="tema" class="campo">
                @foreach (['amarillo','morado','rojo','naranja','verde'] as $t)
                    <option value="{{ $t }}" @selected(\App\Models\LandingSetting::get('tema', config('gym.tema')) === $t)>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ([
                ['hero_titulo', 'Título hero', \App\Models\LandingSetting::get('hero_titulo', config('gym.nombre'))],
                ['hero_subtitulo', 'Subtítulo hero', \App\Models\LandingSetting::get('hero_subtitulo', 'Transforma tu cuerpo...')],
                ['direccion', 'Dirección', \App\Models\LandingSetting::get('direccion', config('gym.direccion'))],
                ['telefono', 'Teléfono', \App\Models\LandingSetting::get('telefono', config('gym.telefono'))],
                ['correo', 'Correo', \App\Models\LandingSetting::get('correo', config('gym.correo'))],
                ['horario', 'Horario', \App\Models\LandingSetting::get('horario', config('gym.horario'))],
                ['footer', 'Footer', \App\Models\LandingSetting::get('footer', 'Los planes están sujetos a cambios.')],
            ] as [$name, $label, $val])
                <div>
                    <label class="block text-xs font-semibold uppercase text-suave mb-1.5">{{ $label }}</label>
                    @if($name === 'hero_subtitulo' || $name === 'footer')
                        <textarea name="{{ $name }}" class="campo">{{ $val }}</textarea>
                    @else
                        <input name="{{ $name }}" value="{{ $val }}" class="campo">
                    @endif
                </div>
            @endforeach
        </div>
        <button class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Guardar textos</button>
    </form>

    <form method="POST" action="{{ route('landing_imagenes.store') }}" enctype="multipart/form-data" class="bg-panel border-2 border-borde p-6 space-y-4 mb-6">
        @csrf
        <div class="grid gap-4 md:grid-cols-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Sección</label>
                <select name="seccion" class="campo">
                    <option value="carrusel">Carrusel</option>
                    <option value="galeria">Galería</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Título</label>
                <input name="titulo" class="campo">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Orden</label>
                <input type="number" name="orden" value="0" class="campo">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Imagen *</label>
                <input type="file" name="imagen[]" accept="image/*" multiple required class="campo">
            </div>
        </div>
        <button class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Subir</button>
    </form>

    <div class="grid gap-4 md:grid-cols-4">
        @foreach ($imagenes as $img)
            <div class="bg-panel border-2 border-borde p-4 space-y-2">
                <img src="{{ asset('storage/'.$img->path) }}" class="w-full h-32 object-cover">
                <p class="text-sm text-suave">{{ $img->seccion }} · #{{ $img->orden }} @if(!$img->activo)(inactiva)@endif</p>
                <form method="POST" action="{{ route('landing_imagenes.update', $img) }}" class="flex gap-2 items-center">
                    @csrf @method('PATCH')
                    <select name="seccion" class="campo text-xs">
                        <option value="carrusel" @selected($img->seccion==='carrusel')>carrusel</option>
                        <option value="galeria" @selected($img->seccion==='galeria')>galeria</option>
                    </select>
                    <input type="number" name="orden" value="{{ $img->orden }}" class="campo text-xs" style="width:4rem">
                    <input type="hidden" name="activo" value="0">
                    <label class="text-xs"><input type="checkbox" name="activo" value="1" @checked($img->activo)> activa</label>
                    <button class="text-xs text-marca">Guardar</button>
                </form>
                <form method="POST" action="{{ route('landing_imagenes.destroy', $img) }}" onsubmit="return confirm('Eliminar imagen?')">
                    @csrf @method('DELETE')
                    <button class="text-peligro text-xs">Eliminar</button>
                </form>
            </div>
        @endforeach
    </div>
@endsection