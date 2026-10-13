<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'correo' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Limite de intentos: 5 por correo + IP
        $llave = Str::lower($datos['correo']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($llave, 5)) {
            $seg = RateLimiter::availableIn($llave);

            throw ValidationException::withMessages([
                'correo' => "Demasiados intentos. Intenta de nuevo en {$seg} segundos.",
            ]);
        }

        // 'activo' => true impide entrar a usuarios desactivados
        $ok = Auth::attempt([
            'correo' => $datos['correo'],
            'password' => $datos['password'],
            'activo' => true,
        ]);

        if (! $ok) {
            RateLimiter::hit($llave);

            throw ValidationException::withMessages([
                'correo' => 'Correo o contraseña incorrectos.',
            ]);
        }

        RateLimiter::clear($llave);
        $request->session()->regenerate();

        Auth::user()->forceFill(['ultimo_acceso' => now()])->save();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
