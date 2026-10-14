<?php
namespace App\Http\Controllers;

use App\Models\LandingSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LandingSettingController extends Controller
{
    private const KEYS = ['tema','hero_titulo','hero_subtitulo','direccion','telefono','correo','horario','footer'];

    public function update(Request $request): RedirectResponse
    {
        foreach (self::KEYS as $key) {
            LandingSetting::set($key, $request->input($key));
        }
        return back()->with('ok', 'Configuracion del landing actualizada.');
    }
}
