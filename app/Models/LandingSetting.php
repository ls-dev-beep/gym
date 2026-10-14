<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingSetting extends Model
{
    protected $table = 'landing_settings';
    protected $guarded = [];

    public static function get(string $key, mixed $default = null): mixed
    {
        $row = static::where('clave', $key)->first();
        return $row ? $row->valor : $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['clave' => $key], ['valor' => $value]);
    }
}
