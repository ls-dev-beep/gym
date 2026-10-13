<?php

namespace App\Http\Controllers;

use App\Models\Socio;
use App\Services\AccesoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class QuioscoController extends Controller
{
    /** Pantalla completa que ven los socios al llegar. */
    public function index()
    {
        return view('quiosco.index');
    }

    /** Mantiene viva la sesion del dispositivo (la pantalla lo llama cada pocos minutos). */
    public function ping(): Response
    {
        return response()->noContent();
    }

    /** Recibe el codigo escaneado y responde con el resultado en JSON. */
    public function validar(Request $request, AccesoService $servicio): JsonResponse
    {
        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:50'],
        ]);

        $codigo = Str::upper(trim($datos['codigo']));
        $socio = Socio::where('codigo', $codigo)->first();

        if (! $socio) {
            return response()->json([
                'estado' => 'no_encontrado',
                'mensaje' => 'Código no válido',
                'detalle' => 'Acércate a recepción',
            ]);
        }

        $res = $servicio->registrar($socio, $request->user(), 'qr');

        // Aviso breve y sin montos: la pantalla la pueden ver otras personas
        $aviso = null;
        if ($res['permitido']) {
            if ($res['adeudo'] > 0) {
                $aviso = 'Pasa por recepción cuando puedas';
            } elseif ($res['dias'] !== null && $res['dias'] <= 7) {
                $aviso = $res['dias'] === 0
                    ? 'Tu membresía vence hoy'
                    : 'Tu membresía vence en ' . $res['dias'] . ($res['dias'] === 1 ? ' día' : ' días');
            }
        }

        return response()->json([
            'estado' => $res['permitido'] ? 'permitido' : 'denegado',
            'nombre' => $socio->nombre . ' ' . $socio->apellidos,
            'inicial' => mb_substr($socio->nombre, 0, 1),
            'foto' => $socio->foto_url ? asset('storage/' . $socio->foto_url) : null,
            'mensaje' => $res['permitido'] ? '¡Adelante!' : 'Acceso denegado',
            'detalle' => $res['permitido']
                ? ($res['repetido']
                    ? 'Tu entrada ya estaba registrada'
                    : trim(($res['plan'] ?? '') . ($res['vence'] ? ' · vence ' . $res['vence'] : '')))
                : ($res['motivo'] . ' · Acércate a recepción'),
            'aviso' => $aviso,
        ]);
    }
}
