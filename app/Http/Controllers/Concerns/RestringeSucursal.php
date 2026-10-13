<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Socio;
use Illuminate\Http\Request;

trait RestringeSucursal
{
    /** Quien no es administrador y tiene sucursal asignada solo ve su sucursal. */
    protected function limitadoASucursal(Request $request): bool
    {
        $u = $request->user();

        return $u->rol->nombre !== 'administrador' && $u->sucursal_id !== null;
    }

    protected function restringirSucursal(Request $request, Socio $socio): void
    {
        if ($this->limitadoASucursal($request) && (int) $request->user()->sucursal_id !== (int) $socio->sucursal_id) {
            abort(403, 'Este socio pertenece a otra sucursal.');
        }
    }
}
