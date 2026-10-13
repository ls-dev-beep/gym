<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RestringeSucursal;
use App\Models\Socio;
use App\Support\CodigoQr;
use Illuminate\Http\Request;

class CredencialController extends Controller
{
    use RestringeSucursal;

    public function show(Request $request, Socio $socio)
    {
        $this->restringirSucursal($request, $socio);

        return view('socios.credencial', [
            'socio' => $socio,
            'qr' => CodigoQr::svg($socio->codigo),
        ]);
    }
}
