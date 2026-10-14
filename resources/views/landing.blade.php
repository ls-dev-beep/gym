<!DOCTYPE html>
<html lang="es" data-tema="{{ config('gym.tema') }}">
<head>
    @include('partials.cabecera')
    <title>{{ config('gym.nombre') }} — Gestión de gimnasio</title>
</head>
<body class="bg-fondo text-texto font-sans min-h-screen">
    <header class="bg-panel border-b-2 border-borde px-6 py-4 flex items-center justify-between">
        <span class="titulo text-2xl text-marca">{{ config('gym.nombre') }}</span>
        <a href="{{ route('login') }}" class="titulo bg-marca text-sobre-marca px-4 py-2 text-lg hover:brightness-110 transition">Iniciar sesión</a>
    </header>
    <main class="max-w-5xl mx-auto p-10 space-y-8">
        <h1 class="titulo text-6xl text-center">{{ config('gym.nombre') }}</h1>
        <p class="text-center text-suave text-lg">Gestiona tu gimnasio sin complicaciones: socios, membresías, pagos, clases, accesos, productos y reportes.</p>

        @if($planes->isNotEmpty())
            <section>
                <h2 class="titulo text-3xl mb-3">Planes y precios</h2>
                <div class="grid md:grid-cols-3 gap-4">
                    @foreach($planes as $plan)
                        <div class="bg-panel border-2 border-borde p-6">
                            <p class="titulo text-2xl">{{ $plan->nombre }}</p>
                            <p class="titulo text-3xl text-marca">${{ number_format($plan->precio, 2) }}</p>
                            <p class="text-suave text-sm">{{ $plan->duracion_dias }} días</p>
                            @if($plan->descripcion)<p class="text-suave text-sm mt-2">{{ $plan->descripcion }}</p>@endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="bg-panel border-2 border-borde p-6 space-y-2">
            <h2 class="titulo text-2xl">Contacto</h2>
            @if(config('gym.direccion'))<p>{{ config('gym.direccion') }}</p>@endif
            @if(config('gym.telefono'))<p>Tel: {{ config('gym.telefono') }}</p>@endif
            @if(config('gym.correo'))<p>Email: {{ config('gym.correo') }}</p>@endif
            @if(config('gym.horario'))<p>Horario: {{ config('gym.horario') }}</p>@endif
        </section>
    </main>
</body>
</html>