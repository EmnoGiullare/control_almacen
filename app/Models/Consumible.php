<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consumible extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_consumible';
    // asignacion en masa
    protected $fillable = ['folio', 'nombre', 'cantidad', 'descripcion', 'tipo_id'];
    // Campos sensibles que NO deben asignarse en masa
    protected $guarded = ['id'];

    // Relación con TipoConsumible (un consumible pertenece a un tipo)
    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoConsumible::class, 'tipo_id');
    }

    // Relación muchos a muchos con Entradas (a través de tbl_RelacionEntradaConsumible)
    public function entradas(): BelongsToMany
    {
        return $this->belongsToMany(Entrada::class, 'tbl_RelacionEntradaConsumible', 'consumible_id', 'entrada_id');
    }

    // Relación muchos a muchos con Salidas (a través de tbl_RelacionSalidaConsumible)
    public function salidas(): BelongsToMany
    {
        return $this->belongsToMany(Salida::class, 'tbl_RelacionSalidaConsumible', 'consumible_id', 'salida_id');
    }
}
