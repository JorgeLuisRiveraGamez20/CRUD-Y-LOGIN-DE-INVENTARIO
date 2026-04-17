<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;

class Inventario extends Model
{
    protected $table = 'inventarios';

    protected $fillable = [
        "nombre",
        "descripcion",
        "precio",
        "stock",
        "usuarioId"
    ];

    public function usuarios(): BelongsTo {
        return $this->belongsTo(Usuario::class, 'usuarioId');
    }
}
