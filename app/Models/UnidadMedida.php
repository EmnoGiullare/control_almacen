<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnidadMedida extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_unidadesmedida';
    // Solo el campo 'unidad_medida' se puede asignar en masa
    protected $fillable = [
        'unidad_medida',
    ];

    // Relación con Herramientas (una unidad de medida tiene muchas herramientas)
    public function herramientas(): HasMany
    {
        return $this->hasMany(Herramienta::class, 'unidad_id');
    }
}
