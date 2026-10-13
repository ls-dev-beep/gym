<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Clase extends Model
{
    protected $table = 'clases';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function sesionesClase(): HasMany
    {
        return $this->hasMany(SesionClase::class, 'clase_id');
    }
}
