<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Configuracion inicial</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-fondo text-texto">
    <div class="max-w-xl mx-auto mt-16 bg-panel border-2 border-borde p-8 space-y-6">
        <h1 class="titulo text-4xl">Bienvenido</h1>
        <p class="text-suave">Configura la sucursal y el usuario administrador para comenzar.</p>
        <form method="POST" action="{{ route('setup.store') }}" class="space-y-4">
            @csrf
            <div><label class="block text-xs font-semibold uppercase text-suave mb-1.5">Sucursal *</label><input name="sucursal" required class="campo"></div>
            <div><label class="block text-xs font-semibold uppercase text-suave mb-1.5">Nombre admin *</label><input name="nombre" required class="campo"></div>
            <div><label class="block text-xs font-semibold uppercase text-suave mb-1.5">Apellidos</label><input name="apellidos" class="campo"></div>
            <div><label class="block text-xs font-semibold uppercase text-suave mb-1.5">Correo *</label><input type="email" name="correo" required class="campo"></div>
            <div><label class="block text-xs font-semibold uppercase text-suave mb-1.5">Contraseña *</label><input type="password" name="password" required class="campo"></div>
            <div><label class="block text-xs font-semibold uppercase text-suave mb-1.5">Confirmar *</label><input type="password" name="password_confirmation" required class="campo"></div>
            <button class="titulo bg-marca text-sobre-marca text-xl px-6 py-3 hover:brightness-110 transition">Comenzar</button>
        </form>
    </div>
</body>
</html>