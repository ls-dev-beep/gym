<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel · Gym</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100">
    <header class="bg-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <span class="font-bold text-slate-800">Gym</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-sm text-slate-600 hover:text-red-600">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow p-6">
            <h1 class="text-xl font-semibold text-slate-800">¡Sesión iniciada correctamente!</h1>
            <dl class="mt-4 space-y-1 text-slate-600">
                <div><dt class="inline font-medium">Correo:</dt> <dd class="inline">{{ auth()->user()->correo }}</dd></div>
                <div><dt class="inline font-medium">Rol:</dt> <dd class="inline">{{ auth()->user()->rol->nombre }}</dd></div>
                <div><dt class="inline font-medium">Sucursal:</dt> <dd class="inline">{{ auth()->user()->sucursal?->nombre ?? 'Sin sucursal' }}</dd></div>
            </dl>
        </div>
    </main>
</body>
</html>
