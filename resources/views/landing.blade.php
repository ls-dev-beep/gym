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
        <h1 class="titulo text-6xl text-center">Gestiona tu gimnasio sin complicaciones</h1>
        <p class="text-center text-suave text-lg">Socios, membresías, pagos, clases, accesos, productos y reportes.</p>
        <div class="grid md:grid-cols-3 gap-4">
            <div class="bg-panel border-2 border-borde p-6"><p class="titulo text-2xl">Socios</p><p class="text-suave">Control y membresías</p></div>
            <div class="bg-panel border-2 border-borde p-6"><p class="titulo text-2xl">Clases</p><p class="text-suave">Agenda y reservas</p></div>
            <div class="bg-panel border-2 border-borde p-6"><p class="titulo text-2xl">Pagos</p><p class="text-suave">Cortes diarios</p></div>
        </div>
    </main>
</body>
</html>