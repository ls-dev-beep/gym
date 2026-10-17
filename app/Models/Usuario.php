<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    public $timestamps = false;

    protected $guarded = [];

    protected $hidden = ['password_hash'];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'debe_cambiar_password' => 'boolean',
            'ultimo_acceso' => 'datetime',
            'creado_en' => 'datetime',
        ];
    }

    // La contrasena vive en 'password_hash' (no en 'password')
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    // Nombre de la columna de contrasena (Laravel lo usa al re-cifrar el hash)
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    // La tabla no tiene remember_token
    public function getRememberTokenName(): string
    {
        return '';
    }

    // Para recuperar contrasena el correo es 'correo'
    public function getEmailForPasswordReset(): string
    {
        return $this->correo;
    }

    public function routeNotificationForMail(): string
    {
        return $this->correo;
    }

    public function esRol(string $nombre): bool
    {
        return $this->rol?->nombre === $nombre;
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }

    public function socios(): HasMany
    {
        return $this->hasMany(Socio::class, 'usuario_id');
    }

    public function instructores(): HasMany
    {
        return $this->hasMany(Instructor::class, 'usuario_id');
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'usuario_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'usuario_id');
    }

    public function bitacora(): HasMany
    {
        return $this->hasMany(Bitacora::class, 'usuario_id');
    }
}
