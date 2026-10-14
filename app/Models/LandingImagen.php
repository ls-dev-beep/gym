<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingImagen extends Model
{
    protected $table = 'landing_imagenes';
    protected $guarded = [];
    protected $casts = ['activo' => 'boolean'];
}
