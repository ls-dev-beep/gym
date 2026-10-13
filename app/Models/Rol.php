<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    protected $table = 'roles';

    public $timestamps = false;

    protected $guarded = [];

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'rol_id');
    }

    public function etiqueta(): string
    {
        return match ($this->nombre) {
            'recepcion' => 'Recepción',
            default => ucfirst($this->nombre),
        };
    }
}
