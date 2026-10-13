<!DOCTYPE html>
<html lang="es" data-tema="{{ config('gym.tema') }}">
<head>
    @include('partials.cabecera')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Entrada · {{ config('gym.nombre') }}</title>
    <style>html, body { height: 100%; overflow: hidden; }</style>
</head>
<body class="bg-fondo text-texto font-sans select-none">

<main id="pantalla" class="relative h-screen w-screen flex flex-col items-center justify-center text-center p-8 bg-fondo text-texto transition-colors duration-150">

    <p id="marca" class="absolute top-6 left-8 titulo text-4xl text-marca cursor-default">{{ config('gym.nombre') }}</p>
    <p id="reloj" class="absolute top-6 right-8 titulo text-4xl opacity-60"></p>

    {{-- Estado de espera --}}
    <section id="espera">
        <div class="franja w-64 mx-auto mb-10"></div>
        <h1 class="titulo text-7xl md:text-9xl leading-none">
            Acerca tu<br><span class="text-marca">credencial</span>
        </h1>
        <p class="text-suave text-2xl md:text-3xl mt-10">Muestra tu código QR frente al lector</p>
    </section>

    {{-- Resultado del escaneo --}}
    <section id="resultado" class="w-full max-w-5xl flex flex-col items-center" style="display:none">
        <img id="foto" alt="" class="size-56 object-cover mb-8 border-4 border-current" style="display:none">
        <div id="inicial" class="size-56 mb-8 border-4 border-current titulo text-9xl items-center justify-center" style="display:none"></div>

        <p id="mensaje" class="titulo text-7xl md:text-9xl leading-none"></p>
        <p id="nombre" class="titulo text-4xl md:text-6xl mt-6"></p>
        <p id="detalle" class="text-2xl md:text-4xl font-semibold mt-4"></p>
        <p id="aviso" class="text-2xl md:text-3xl font-bold uppercase mt-6"></p>
    </section>

    {{-- Campo invisible que recibe lo que escribe el lector --}}
    <input id="codigo" type="text" autocomplete="off" autocapitalize="characters" autofocus aria-label="Código"
           class="absolute opacity-0 w-px h-px bottom-0 left-0">

    <button id="pantalla-completa" type="button"
            class="absolute bottom-4 right-6 text-xs uppercase tracking-wide text-[#5c5c5c] hover:text-texto cursor-pointer">
        Pantalla completa
    </button>

    <form id="salir" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
</main>

<script>
    const URL_VALIDAR = @json(route('quiosco.validar'));
    const URL_PING = @json(route('quiosco.ping'));
    const TOKEN = document.querySelector('meta[name="csrf-token"]').content;

    const pantalla = document.getElementById('pantalla');
    const campo = document.getElementById('codigo');
    const espera = document.getElementById('espera');
    const resultado = document.getElementById('resultado');
    const el = (id) => document.getElementById(id);

    const BASE = 'relative h-screen w-screen flex flex-col items-center justify-center text-center p-8 transition-colors duration-150';
    const VARIANTE = {
        espera: 'bg-fondo text-texto',
        permitido: 'bg-marca text-sobre-marca',
        denegado: 'bg-peligro text-white',
    };

    let enCurso = false;
    let temporizador = null;
    let audio = null;

    // ---- Foco siempre en el campo del lector ----
    const enfocar = () => campo.focus();
    campo.addEventListener('blur', () => setTimeout(enfocar, 50));
    document.addEventListener('click', enfocar);
    enfocar();

    // ---- Reloj ----
    function actualizarReloj() {
        el('reloj').textContent = new Date().toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
    }
    setInterval(actualizarReloj, 1000);
    actualizarReloj();

    // ---- Mantener la sesión viva ----
    setInterval(() => fetch(URL_PING, { credentials: 'same-origin' }).catch(() => {}), 5 * 60 * 1000);

    // ---- Sonido ----
    function pitar(ok) {
        try {
            audio = audio || new (window.AudioContext || window.webkitAudioContext)();
            const osc = audio.createOscillator();
            const vol = audio.createGain();
            osc.connect(vol);
            vol.connect(audio.destination);
            osc.type = 'square';
            osc.frequency.value = ok ? 880 : 220;
            vol.gain.value = 0.08;
            osc.start();
            osc.stop(audio.currentTime + (ok ? 0.18 : 0.6));
        } catch (e) { /* sin sonido */ }
    }

    // ---- Pantallas ----
    function volverAEspera() {
        pantalla.className = BASE + ' ' + VARIANTE.espera;
        resultado.style.display = 'none';
        espera.style.display = '';
    }

    function mostrar(d) {
        const tipo = d.estado === 'permitido' ? 'permitido' : 'denegado';
        pantalla.className = BASE + ' ' + VARIANTE[tipo];
        espera.style.display = 'none';
        resultado.style.display = 'flex';

        const foto = el('foto');
        const inicial = el('inicial');
        foto.style.display = 'none';
        inicial.style.display = 'none';
        if (d.foto) {
            foto.src = d.foto;
            foto.style.display = 'block';
        } else if (d.inicial) {
            inicial.textContent = d.inicial;
            inicial.style.display = 'flex';
        }

        el('mensaje').textContent = d.mensaje || '';
        el('nombre').textContent = d.nombre || '';
        el('detalle').textContent = d.detalle || '';
        el('aviso').textContent = d.aviso || '';

        pitar(tipo === 'permitido');

        clearTimeout(temporizador);
        temporizador = setTimeout(volverAEspera, tipo === 'permitido' ? 4000 : 7000);
    }

    function mostrarError(texto) {
        mostrar({ estado: 'denegado', mensaje: 'Sin servicio', detalle: texto });
    }

    // ---- Envío del código ----
    campo.addEventListener('keydown', async (e) => {
        if (e.key !== 'Enter') return;
        e.preventDefault();

        const codigo = campo.value.trim();
        campo.value = '';
        if (!codigo || enCurso) return;

        enCurso = true;
        try {
            const resp = await fetch(URL_VALIDAR, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': TOKEN,
                },
                body: JSON.stringify({ codigo }),
            });

            const tipo = resp.headers.get('content-type') || '';
            if (!tipo.includes('application/json')) {
                // La sesión caducó: volvió al login
                mostrarError('Sesión vencida. Avisa a recepción.');
                setTimeout(() => location.reload(), 5000);
            } else if (resp.status === 419) {
                mostrarError('Sesión vencida. Avisa a recepción.');
                setTimeout(() => location.reload(), 5000);
            } else if (resp.status === 422) {
                mostrar({ estado: 'no_encontrado', mensaje: 'Código no válido', detalle: 'Acércate a recepción' });
            } else if (resp.status === 429) {
                mostrarError('Demasiados intentos. Espera un momento.');
            } else if (!resp.ok) {
                mostrarError('Intenta de nuevo o avisa a recepción.');
            } else {
                mostrar(await resp.json());
            }
        } catch (err) {
            mostrarError('Sin conexión. Avisa a recepción.');
        } finally {
            enCurso = false;
        }
    });

    // ---- Pantalla completa ----
    el('pantalla-completa').addEventListener('click', () => {
        document.documentElement.requestFullscreen?.();
    });

    // ---- Salida oculta para el personal: 5 toques seguidos sobre el nombre del gimnasio ----
    let toques = 0;
    let ultimoToque = 0;
    el('marca').addEventListener('click', () => {
        const ahora = Date.now();
        toques = ahora - ultimoToque < 1500 ? toques + 1 : 1;
        ultimoToque = ahora;
        if (toques >= 5) {
            toques = 0;
            if (confirm('¿Salir del modo quiosco?')) el('salir').submit();
        }
    });
</script>
</body>
</html>
