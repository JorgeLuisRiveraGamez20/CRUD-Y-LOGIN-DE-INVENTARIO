<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Inventario;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';

    protected $fillable = [
        "nombre",
        "email",
        "password"
    ];

    public function inventarios(): HasMany {
        return $this->hasMany(Inventario::class, 'usuarioId');
    }
}