<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedidaCorporal extends Model
{
    protected $table = 'medidas_corporales';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'medido_en' => 'date',
        ];
    }

    public function socio(): BelongsTo
    {
        return $this->belongsTo(Socio::class, 'socio_id');
    }
}
