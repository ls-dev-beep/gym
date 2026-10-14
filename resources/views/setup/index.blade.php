<!DOCTYPE html>
<html lang="es" data-tema="{{ config('gym.tema') }}">
<head>
    @include('partials.cabecera')
    <title>Configuracion inicial — {{ config('gym.nombre') }}</title>
</head>
<body class="bg-fondo text-texto font-sans min-h-screen">
    <div class="max-w-xl mx-auto mt-16 bg-panel border-2 border-borde p-8 space-y-6">
        <h1 class="titulo text-4xl">Bienvenido</h1>
        <p class="text-suave">Configura la sucursal y el usuario administrador para comenzar.</p>
        <form method="POST" action="{{ route('setup.store') }}" class="space-y-4">
            @csrf
            @foreach ([
                ['sucursal', 'Sucursal *', 'text'],
                ['nombre', 'Nombre admin *', 'text'],
                ['apellidos', 'Apellidos', 'text'],
                ['correo', 'Correo *', 'email'],
            ] as [$n, $l, $t])
                <div>
                    <label class="block text-xs font-semibold uppercase text-suave mb-1.5">{{ $l }}</label>
                    <input type="{{ $t }}" name="{{ $n }}" class="campo" required="{{ in_array($n, ['sucursal','nombre','correo']) ? 'required' : '' }}">
                </div>
            @endforeach
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Contraseña *</label>
                <input type="password" name="password" required class="campo">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Confirmar *</label>
                <input type="password" name="password_confirmation" required class="campo">
            </div>
            <button class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Comenzar</button>
        </form>
    </div>
</body>
</html>