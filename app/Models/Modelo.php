<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Modelo extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_modelos';
    // Solo el campo 'modelo' se puede asignar en masa
    protected $fillable = [
        'modelo',
    ];

    // Relación con Herramientas (un modelo tiene muchas herramientas)
    public function herramientas(): HasMany
    {
        return $this->hasMany(Herramienta::class, 'modelo_id');
    }
}
