<!DOCTYPE html>
<html lang="es" data-tema="{{ \App\Models\LandingSetting::get('tema', config('gym.tema')) }}">
<head>
    @include('partials.cabecera')
    <title>Configuracion inicial — {{ config('gym.nombre') }}</title>
</head>
<body class="bg-fondo text-texto font-sans min-h-screen">
    <div class="max-w-xl mx-auto mt-16 bg-panel border-2 border-borde p-8 space-y-6">
        <h1 class="titulo text-4xl">Crea tu contraseña</h1>
        <p class="text-suave">Para continuar, define tu nueva contraseña.</p>
        <form method="POST" action="{{ route('password.change.update') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Contraseña actual</label>
                <input type="password" name="password_actual" required class="campo">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Nueva contraseña</label>
                <input type="password" name="password" required class="campo">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-suave mb-1.5">Confirmar</label>
                <input type="password" name="password_confirmation" required class="campo">
            </div>
            <button class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Guardar</button>
        </form>
    </div>
</body>
</html>