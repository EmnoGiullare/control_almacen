<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Marca extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_marcas';
    // Solo el campo 'marca' se puede asignar en masa
    protected $fillable = [
        'marca',
    ];

    // Relación con Herramientas (una marca tiene muchas herramientas)
    public function herramientas(): HasMany
    {
        return $this->hasMany(Herramienta::class, 'marca_id');
    }
}
