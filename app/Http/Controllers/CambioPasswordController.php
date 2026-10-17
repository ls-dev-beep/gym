<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CambioPasswordController extends Controller
{
    public function show()
    {
        return view('auth.password_change');
    }

    public function update(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'password_actual' => ['required', 'current_password'],
            'password' => ['required', Password::min(8)->letters()->numbers(), 'confirmed'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'current_password' => 'La contraseña actual no es correcta.',
            'min' => 'La contraseña debe tener al menos 8 caracteres.',
        ], [
            'password_actual' => 'contraseña actual',
            'password' => 'nueva contraseña',
        ]);

        $user = $request->user();
        $user->forceFill([
            'password_hash' => Hash::make($datos['password']),
            'debe_cambiar_password' => false,
        ])->save();

        return redirect()->route('dashboard')->with('ok', 'Contraseña actualizada.');
    }
}
