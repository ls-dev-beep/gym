<!DOCTYPE html>
<html lang="es" data-tema="{{ \App\Models\LandingSetting::get('tema', config('gym.tema')) }}">
<head>
    @include('partials.cabecera')
    <title>Iniciar sesión · {{ config('gym.nombre') }}</title>
</head>
<body class="min-h-screen bg-fondo text-texto font-sans">
    <div class="min-h-screen flex flex-wrap">

        {{-- Lado de marca --}}
        <div class="flex-1 basis-[28rem] bg-menu border-r-2 border-borde p-8 md:p-14 flex flex-col justify-end gap-6">
            <div class="franja w-40"></div>
            <h1 class="titulo text-6xl md:text-8xl leading-[0.95]">
                Sin<br>excusas.<br><span class="text-marca">Entrena.</span>
            </h1>
            <p class="titulo text-2xl text-marca">{{ config('gym.nombre') }}</p>
        </div>

        {{-- Formulario --}}
        <div class="flex-1 basis-[24rem] flex items-center justify-center p-8">
            <div class="w-full max-w-sm space-y-5">
                <a href="{{ url('/') }}" class="titulo text-sm text-suave hover:text-marca">← Volver al sitio</a>
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <h2 class="titulo text-4xl">Iniciar sesión</h2>

                <div>
                    <label for="correo" class="block text-xs font-semibold uppercase text-suave mb-1.5">Correo</label>
                    <input id="correo" name="correo" type="email" value="{{ old('correo') }}" required autofocus class="campo">
                    @error('correo')
                        <p class="text-sm text-peligro mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase text-suave mb-1.5">Contraseña</label>
                    <input id="password" name="password" type="password" required class="campo">
                    @error('password')
                        <p class="text-sm text-peligro mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="titulo w-full bg-marca text-sobre-marca text-2xl py-4 hover:brightness-110 transition cursor-pointer">
                    Entrar
                </button>
            </form>
        </div>
    </div>
</body>
</html>
