<!DOCTYPE html>
<html lang="es" data-tema="{{ \App\Models\LandingSetting::get('tema', config('gym.tema')) }}">
<head>
    @include('partials.cabecera')
    <title>@yield('titulo', 'Panel') · {{ config('gym.nombre') }}</title>
</head>
<body class="bg-fondo text-texto font-sans min-h-screen">
@php
    $usuario = auth()->user();
    $rol = $usuario->rol->nombre;

    // [texto, nombre de la ruta, roles que lo ven]
    // Cuando exista la ruta, el enlace se activa solo.
    $menu = [
        ['Panel',             'dashboard',        ['administrador', 'recepcion', 'entrenador', 'socio']],
        ['Portal',            'portal.index',     ['socio']],
        ['Socios',            'socios.index',     ['administrador', 'recepcion', 'entrenador']],
        ['Membresías',        'membresias.index', ['administrador', 'recepcion']],
        ['Planes',            'planes.index',     ['administrador']],
        ['Pagos',             'pagos.index',      ['administrador', 'recepcion']],
        ['Control de acceso', 'acceso.index',     ['administrador', 'recepcion']],
        ['Clases',            'clases.index',     ['administrador', 'recepcion', 'entrenador', 'socio']],
        ['Ejercicios',        'ejercicios.index', ['administrador', 'entrenador']],
        ['Rutinas',           'rutinas.index',    ['administrador', 'entrenador', 'socio']],
        ['Productos',         'productos.index',  ['administrador', 'recepcion']],
        ['Ventas',            'ventas.index',     ['administrador', 'recepcion']],
        ['Activos',           'activos.index',    ['administrador', 'recepcion']],
        ['Landing',           'landing_imagenes.index', ['administrador']],
        ['Reportes',          'reportes.index',   ['administrador']],
        ['Instructores',      'instructores.index', ['administrador']],
        ['Usuarios',          'usuarios.index',   ['administrador']],
    ];
@endphp

<div class="flex h-screen overflow-hidden">
    {{-- Menú lateral --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-30 w-64 -translate-x-full bg-menu border-r-2 border-borde py-7 transition-transform md:static md:translate-x-0 md:h-screen md:overflow-y-auto overflow-y-auto no-scrollbar">
        <div class="titulo text-3xl text-marca px-6 pb-7">{{ config('gym.nombre') }}</div>

        <nav class="flex flex-col gap-0.5">
            @foreach ($menu as [$texto, $ruta, $roles])
                @continue(! in_array($rol, $roles, true))

                @if (Route::has($ruta))
                    <a href="{{ route($ruta) }}"
                       class="titulo text-lg px-6 py-3.5 {{ request()->routeIs($ruta, \Illuminate\Support\Str::before($ruta, '.') . '.*') ? 'bg-marca text-sobre-marca' : 'text-[#bdbdbd] hover:bg-panel hover:text-texto' }}">
                        {{ $texto }}
                    </a>
                @else
                    <span class="titulo text-lg px-6 py-3.5 text-[#5c5c5c] cursor-not-allowed flex items-center justify-between">
                        {{ $texto }}
                        <span class="font-sans text-[10px] font-semibold tracking-wide">PRONTO</span>
                    </span>
                @endif
            @endforeach
        </nav>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        {{-- Barra superior --}}
        <header class="bg-panel border-b-2 border-borde h-14 flex items-center justify-between px-4">
            <button id="btn-menu" type="button" class="md:hidden text-texto text-2xl leading-none" aria-label="Abrir menú">☰</button>

            <div class="ml-auto flex items-center gap-4 text-sm font-semibold text-[#bdbdbd]">
                <span class="hidden sm:inline">{{ $usuario->correo }} · <span class="capitalize">{{ $rol }}</span></span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="border-2 border-marca text-marca px-3 py-1.5 uppercase font-bold hover:bg-marca hover:text-sobre-marca transition cursor-pointer">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </header>

        {{-- Contenido de cada pantalla --}}
        <main class="flex-1 overflow-y-auto p-6 md:p-10 space-y-7 no-scrollbar">
            @if (session('ok'))
                <div class="bg-marca text-sobre-marca px-5 py-3 font-bold uppercase">{{ session('ok') }}</div>
            @endif

            @if (session('error'))
                <div class="bg-peligro text-white px-5 py-3 font-bold uppercase">{{ session('error') }}</div>
            @endif

            @yield('contenido')
        </main>
    </div>
</div>

<script>
    document.getElementById('btn-menu')?.addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
    });
</script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/es.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            flatpickr('input[type="date"]', { locale: 'es', dateFormat: 'Y-m-d', allowInput: true });
        });
    </script>
</body>
</html>
