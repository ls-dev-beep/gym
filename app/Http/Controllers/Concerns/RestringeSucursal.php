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
        $this->restringirSucursalId($request, $socio->sucursal_id, 'Este socio pertenece a otra sucursal.');
    }

    protected function restringirSucursalId(Request $request, int|string|null $sucursalId, string $mensaje = 'Este registro pertenece a otra sucursal.'): void
    {
        if ($this->limitadoASucursal($request) && (int) $request->user()->sucursal_id !== (int) $sucursalId) {
            abort(403, $mensaje);
        }
    }
}
