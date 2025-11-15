<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoConsumible extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_tiposconsumible';
    // asignacion en masa
    protected $fillable = ['tipo'];

    // Relación con Consumibles (un tipo tiene muchos consumibles)
    public function consumibles(): HasMany
    {
        return $this->hasMany(Consumible::class, 'tipo_id');
    }
}
