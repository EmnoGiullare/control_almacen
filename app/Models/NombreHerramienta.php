<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class NombreHerramienta extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_nombreherramientas';
    // Solo el campo 'marca' se puede asignar en masa
    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    // Relación con Herramientas (una marca tiene muchas herramientas)
    public function herramientas(): HasMany
    {
        return $this->hasMany(Herramienta::class, 'nombre_id');
    }
}
