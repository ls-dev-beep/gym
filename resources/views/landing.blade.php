<!DOCTYPE html>
<html lang="es" data-tema="{{ \App\Models\LandingSetting::get('tema', config('gym.tema')) }}">
<head>
    @include('partials.cabecera')
    <title>{{ config('gym.nombre') }} — Bienvenido</title>
    <style>
        .carousel { position: relative; overflow: hidden; }
        .carousel-track { display: flex; transition: transform .5s ease; }
        .carousel-slide { min-width: 100%; }
    </style>
    <style>
        .carousel-slide { height: 100%; }
        [data-tema="amarillo"] .glow { box-shadow: 0 0 18px rgba(250, 204, 21, 0.35); }
        [data-tema="morado"] .glow { box-shadow: 0 0 18px rgba(168, 85, 247, 0.35); }
        [data-tema="rojo"] .glow { box-shadow: 0 0 18px rgba(239, 68, 68, 0.35); }
        [data-tema="naranja"] .glow { box-shadow: 0 0 18px rgba(249, 115, 22, 0.35); }
        [data-tema="verde"] .glow { box-shadow: 0 0 18px rgba(34, 197, 94, 0.35); }
    </style>
</head>
<body class="bg-fondo text-texto font-sans min-h-screen">
    <header class="bg-panel border-b-2 border-borde px-6 py-4 flex items-center justify-between">
        <span class="titulo text-2xl text-marca">{{ config('gym.nombre') }}</span>
        <a href="{{ route('login') }}" class="titulo bg-marca text-sobre-marca px-4 py-2 text-lg hover:brightness-110 transition">Iniciar sesión</a>
    </header>

    <section class="max-w-6xl mx-auto p-6 grid md:grid-cols-2 gap-8 items-center">
        <div>
            <h1 class="titulo text-7xl leading-none">{{ \App\Models\LandingSetting::get('hero_titulo', config('gym.nombre')) }}</h1>
            <p class="mt-4 text-suave text-lg">{{ \App\Models\LandingSetting::get('hero_subtitulo', 'Transforma tu cuerpo y tu disciplina.') }}</p>
            <a href="{{ route('login') }}" class="inline-block mt-6 titulo bg-marca text-sobre-marca px-6 py-3 text-xl hover:brightness-110 transition">Comenzar</a>
        </div>
        <div class="carousel bg-panel border-2 border-borde" id="carousel" style="height: auto;">
            <div class="carousel-track" id="track">
                @forelse ($carrusel as $img)
                    <div class="carousel-slide flex items-center justify-center"><img src="{{ asset('storage/'.$img->path) }}" class="max-w-full max-h-[480px] w-auto h-auto object-contain"></div>
                @empty
                    <div class="carousel-slide flex items-center justify-center"><span class="text-suave">Agrega imágenes desde el panel</span></div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto p-6">
        <h2 class="titulo text-3xl mb-3">Galería</h2>
        <div class="columns-2 md:columns-4 gap-2 space-y-2">
            @forelse ($galeria as $img)
                <div class="break-inside-avoid bg-panel border-2 border-borde overflow-hidden mb-2 transition hover:scale-[1.02] glow"><img src="{{ asset('storage/'.$img->path) }}" class="w-full h-auto"></div>
            @empty
                <div class="bg-panel border-2 border-borde h-32 flex items-center justify-center text-suave col-span-4">Agrega imágenes desde el panel</div>
            @endforelse
        </div>
    </section>

    @if($planes->isNotEmpty())
        <section class="max-w-6xl mx-auto p-6">
            <h2 class="titulo text-3xl mb-3">Planes</h2>
            <div class="grid md:grid-cols-3 gap-4">
                @foreach($planes as $plan)
                    <div class="bg-panel border-2 border-borde p-6">
                        <p class="titulo text-2xl">{{ $plan->nombre }}</p>
                        <p class="titulo text-3xl text-marca">${{ number_format($plan->precio, 2) }}</p>
                        <p class="text-suave text-sm">{{ $plan->duracion_dias }} días</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="max-w-6xl mx-auto p-6 grid md:grid-cols-2 gap-6">
        <div class="bg-panel border-2 border-borde p-6">
            <h2 class="titulo text-2xl mb-3">Ubicación</h2>
            <p class="text-suave">{{ \App\Models\LandingSetting::get('direccion', config('gym.direccion')) ?: 'Dirección pendiente' }}</p>
            <p class="text-suave">Tel: {{ \App\Models\LandingSetting::get('telefono', config('gym.telefono')) ?: '-' }}</p>
            <p class="text-suave">Email: {{ \App\Models\LandingSetting::get('correo', config('gym.correo')) ?: '-' }}</p>
            <p class="text-suave">Horario: {{ \App\Models\LandingSetting::get('horario', config('gym.horario')) ?: '-' }}</p>
        </div>
        <div class="bg-panel border-2 border-borde h-64 flex items-center justify-center text-suave">Mapa</div>
    </section>

    <footer class="bg-panel border-t-2 border-borde mt-10 p-6 text-center text-suave">
        <p>{{ \App\Models\LandingSetting::get('hero_titulo', config('gym.nombre')) }} · {{ \App\Models\LandingSetting::get('direccion', config('gym.direccion')) }} · {{ \App\Models\LandingSetting::get('telefono', config('gym.telefono')) }} · {{ \App\Models\LandingSetting::get('correo', config('gym.correo')) }}</p>
        <p class="text-xs mt-2">{{ \App\Models\LandingSetting::get('footer', 'Los planes están sujetos a cambios.') }}</p>
    </footer>

    <script>
        (function () {
            const track = document.getElementById('track');
            if (!track) return;
            let i = 0;
            const slides = track.children.length;
            setInterval(() => {
                i = (i + 1) % slides;
                track.style.transform = 'translateX(-' + (i * 100) + '%)';
            }, 3000);
        })();
    </script>
</body>
</html>