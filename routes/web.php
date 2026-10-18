<?php

use App\Http\Controllers\AccesoController;
use App\Http\Controllers\ActivoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CambioPasswordController;
use App\Http\Controllers\ClaseController;
use App\Http\Controllers\EjercicioController;
use App\Http\Controllers\CredencialController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\LandingImagenController;
use App\Http\Controllers\LandingSettingController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\MembresiaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ReservacionController;
use App\Http\Controllers\SesionClaseController;
use App\Http\Controllers\QuioscoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RutinaController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\SocioController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! \App\Models\Usuario::exists()) {
        return redirect()->route('setup');
    }
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    $planes = \App\Models\Plan::where('activo', true)->orderBy('precio')->get();
    $carrusel = \App\Models\LandingImagen::where('seccion', 'carrusel')->where('activo', true)->orderBy('orden')->get();
    $galeria = \App\Models\LandingImagen::where('seccion', 'galeria')->where('activo', true)->orderBy('orden')->get();
    return view('landing', compact('planes', 'carrusel', 'galeria'));
});

Route::middleware('guest')->group(function () {
    Route::get('/setup', [SetupController::class, 'show'])->name('setup');
    Route::post('/setup', [SetupController::class, 'store'])->name('setup.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/cambio-password', [CambioPasswordController::class, 'show'])->name('password.change');
    Route::post('/cambio-password', [CambioPasswordController::class, 'update'])->name('password.change.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/panel', DashboardController::class)->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // ---------- Socios ----------
    Route::middleware('rol:administrador,recepcion')->group(function () {
        Route::get('/socios/crear', [SocioController::class, 'create'])->name('socios.create');
        Route::post('/socios', [SocioController::class, 'store'])->name('socios.store');
        Route::get('/socios/{socio}/editar', [SocioController::class, 'edit'])->name('socios.edit');
        Route::put('/socios/{socio}', [SocioController::class, 'update'])->name('socios.update');
        Route::patch('/socios/{socio}/estado', [SocioController::class, 'cambiarEstado'])->name('socios.estado');
    });

    Route::middleware('rol:administrador,recepcion,entrenador')->group(function () {
        Route::get('/socios', [SocioController::class, 'index'])->name('socios.index');
        Route::get('/socios/{socio}', [SocioController::class, 'show'])->name('socios.show');
    });

    // ---------- Planes (solo administrador) ----------
    Route::middleware('rol:administrador')->group(function () {
        Route::get('/planes', [PlanController::class, 'index'])->name('planes.index');
        Route::get('/planes/crear', [PlanController::class, 'create'])->name('planes.create');
        Route::post('/planes', [PlanController::class, 'store'])->name('planes.store');
        Route::get('/planes/{plan}/editar', [PlanController::class, 'edit'])->name('planes.edit');
        Route::put('/planes/{plan}', [PlanController::class, 'update'])->name('planes.update');
        Route::patch('/planes/{plan}/estado', [PlanController::class, 'cambiarEstado'])->name('planes.estado');
    });

    // ---------- Membresias (administrador y recepcion) ----------
    Route::middleware('rol:administrador,recepcion')->group(function () {
        Route::get('/membresias', [MembresiaController::class, 'index'])->name('membresias.index');
        Route::get('/socios/{socio}/membresias/crear', [MembresiaController::class, 'create'])->name('membresias.create');
        Route::post('/socios/{socio}/membresias', [MembresiaController::class, 'store'])->name('membresias.store');
        Route::patch('/membresias/{membresia}/cancelar', [MembresiaController::class, 'cancelar'])->name('membresias.cancelar');
    });

    // ---------- Pagos ----------
    Route::middleware('rol:administrador,recepcion')->group(function () {
        Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
        Route::get('/pagos/corte', [PagoController::class, 'corte'])->name('pagos.corte');
        Route::get('/pagos/{pago}', [PagoController::class, 'show'])->name('pagos.show');
        Route::get('/pagos/{pago}/recibo', [PagoController::class, 'recibo'])->name('pagos.recibo');
        Route::post('/pagos/{pago}/cobrar', [PagoController::class, 'cobrar'])->name('pagos.cobrar');
        Route::patch('/pagos/{pago}/cancelar', [PagoController::class, 'cancelar'])->name('pagos.cancelar');
    });

    // Los reembolsos solo los hace el administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::post('/pagos/{pago}/reembolsar', [PagoController::class, 'reembolsar'])->name('pagos.reembolsar');
    });

    // ---------- Control de acceso y credencial ----------
    Route::middleware('rol:administrador,recepcion')->group(function () {
        Route::get('/acceso', [AccesoController::class, 'index'])->name('acceso.index');
        Route::post('/acceso', [AccesoController::class, 'registrar'])->name('acceso.registrar');
        Route::post('/socios/{socio}/entrada', [AccesoController::class, 'manual'])->name('acceso.manual');
        Route::get('/socios/{socio}/credencial', [CredencialController::class, 'show'])->name('socios.credencial');
    });

    // ---------- Pantalla de entrada para los socios (quiosco) ----------
    Route::middleware('rol:administrador,recepcion,quiosco')->group(function () {
        Route::get('/entrada', [QuioscoController::class, 'index'])->name('quiosco.index');
        Route::get('/entrada/ping', [QuioscoController::class, 'ping'])->name('quiosco.ping');
        Route::post('/entrada/validar', [QuioscoController::class, 'validar'])
            ->middleware('throttle:60,1')
            ->name('quiosco.validar');
    });

    // ---------- Usuarios e instructores (solo administrador) ----------
    Route::middleware('rol:administrador')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::patch('/usuarios/{usuario}/estado', [UsuarioController::class, 'cambiarEstado'])->name('usuarios.estado');

        Route::get('/instructores', [InstructorController::class, 'index'])->name('instructores.index');
        Route::get('/instructores/crear', [InstructorController::class, 'create'])->name('instructores.create');
        Route::post('/instructores', [InstructorController::class, 'store'])->name('instructores.store');
        Route::get('/instructores/{instructor}/editar', [InstructorController::class, 'edit'])->name('instructores.edit');
        Route::put('/instructores/{instructor}', [InstructorController::class, 'update'])->name('instructores.update');
        Route::patch('/instructores/{instructor}/estado', [InstructorController::class, 'cambiarEstado'])->name('instructores.estado');
    });

    // ---------- Clases: catalogo de tipos (solo administrador) ----------
    Route::middleware('rol:administrador')->prefix('clases/tipos')->name('clases.tipos.')->group(function () {
        Route::get('/', [ClaseController::class, 'index'])->name('index');
        Route::get('/crear', [ClaseController::class, 'create'])->name('create');
        Route::post('/', [ClaseController::class, 'store'])->name('store');
        Route::get('/{clase}/editar', [ClaseController::class, 'edit'])->name('edit');
        Route::put('/{clase}', [ClaseController::class, 'update'])->name('update');
        Route::patch('/{clase}/estado', [ClaseController::class, 'cambiarEstado'])->name('estado');
    });

    // ---------- Clases: programar sesiones y reservar (administrador y recepcion) ----------
    Route::middleware('rol:administrador,recepcion')->group(function () {
        Route::get('/clases/sesiones/crear', [SesionClaseController::class, 'create'])->name('clases.sesiones.create');
        Route::post('/clases/sesiones', [SesionClaseController::class, 'store'])->name('clases.sesiones.store');
        Route::patch('/clases/sesiones/{sesion}/cancelar', [SesionClaseController::class, 'cancelar'])->name('clases.sesiones.cancelar');
        Route::post('/clases/sesiones/{sesion}/reservar', [ReservacionController::class, 'store'])->name('clases.reservar');
        Route::patch('/clases/reservaciones/{reservacion}/cancelar', [ReservacionController::class, 'cancelar'])->name('clases.reservaciones.cancelar');
    });

    // ---------- Clases: agenda y asistencia (tambien el entrenador) ----------
    // ---------- Productos (administrador y recepcion) ----------

Route::middleware('rol:administrador')->patch('/landing-settings', [LandingSettingController::class, 'update'])->name('landing_settings.update');

Route::middleware('rol:administrador')->prefix('landing-imagenes')->name('landing_imagenes.')->group(function () {
    Route::get('/', [LandingImagenController::class, 'index'])->name('index');
    Route::post('/', [LandingImagenController::class, 'store'])->name('store');
    Route::patch('/{imagen}', [LandingImagenController::class, 'update'])->name('update');
    Route::delete('/{imagen}', [LandingImagenController::class, 'destroy'])->name('destroy');
});

Route::middleware('rol:administrador,recepcion')->prefix('activos')->name('activos.')->group(function () {
    Route::get('/', [ActivoController::class, 'index'])->name('index');
    Route::get('/crear', [ActivoController::class, 'create'])->name('create');
    Route::post('/', [ActivoController::class, 'store'])->name('store');
});


Route::middleware('rol:administrador,recepcion')->prefix('productos')->name('productos.')->group(function () {
        Route::get('/', [ProductoController::class, 'index'])->name('index');
        Route::get('/crear', [ProductoController::class, 'create'])->name('create');
        Route::post('/', [ProductoController::class, 'store'])->name('store');
        Route::get('/{producto}/editar', [ProductoController::class, 'edit'])->name('edit');
        Route::put('/{producto}', [ProductoController::class, 'update'])->name('update');
        Route::patch('/{producto}/estado', [ProductoController::class, 'cambiarEstado'])->name('estado');
});

Route::middleware('rol:administrador,recepcion')->prefix('ventas')->name('ventas.')->group(function () {
    Route::get('/', [VentaController::class, 'index'])->name('index');
    Route::get('/crear', [VentaController::class, 'create'])->name('create');
    Route::post('/', [VentaController::class, 'store'])->name('store');
    Route::get('/{venta}', [VentaController::class, 'show'])->name('show');
});

Route::middleware('rol:administrador,entrenador')->prefix('ejercicios')->name('ejercicios.')->group(function () {
    Route::get('/', [EjercicioController::class, 'index'])->name('index');
    Route::get('/crear', [EjercicioController::class, 'create'])->name('create');
    Route::post('/', [EjercicioController::class, 'store'])->name('store');
    Route::get('/{ejercicio}/editar', [EjercicioController::class, 'edit'])->name('edit');
    Route::put('/{ejercicio}', [EjercicioController::class, 'update'])->name('update');
    Route::delete('/{ejercicio}', [EjercicioController::class, 'destroy'])->name('destroy');
});

// Rutinas: el personal las gestiona; el socio solo las observa
Route::prefix('rutinas')->name('rutinas.')->group(function () {
    Route::middleware('rol:administrador,entrenador')->group(function () {
        Route::get('/crear', [RutinaController::class, 'create'])->name('create');
        Route::post('/', [RutinaController::class, 'store'])->name('store');
    });
    Route::middleware('rol:administrador,entrenador,socio')->group(function () {
        Route::get('/', [RutinaController::class, 'index'])->name('index');
        Route::get('/{rutina}', [RutinaController::class, 'show'])->whereNumber('rutina')->name('show');
    });
});
Route::middleware('rol:administrador')->get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

Route::middleware('rol:socio')->get('/portal', [PortalController::class, 'index'])->name('portal.index');

// Agenda de clases: el socio también puede consultarla, pero solo observarla
    Route::middleware('rol:administrador,recepcion,entrenador,socio')->group(function () {
        Route::get('/clases', [SesionClaseController::class, 'index'])->name('clases.index');
        Route::get('/clases/sesiones/{sesion}', [SesionClaseController::class, 'show'])
            ->whereNumber('sesion')->name('clases.sesiones.show');
    });

    // Marcar asistencia sigue siendo exclusivo del personal
    Route::middleware('rol:administrador,recepcion,entrenador')
        ->patch('/clases/reservaciones/{reservacion}/asistencia', [ReservacionController::class, 'asistencia'])
        ->name('clases.reservaciones.asistencia');
});
