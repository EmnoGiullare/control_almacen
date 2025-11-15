<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;


class Entrada extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_entradas';

    protected $fillable = [
        'precio',   // Precio del producto (puede asignarse en masa)
        'notas',
        'iva',      // IVA del producto (puede asignarse en masa)
        'cantidad', // Cantidad del producto (puede asignarse en masa)
        'orden_id', // Clave foránea (no debe asignarse en masa directamente)
    ];

    protected $guarded = [
        'id',       // Clave primaria
    ];

    // Relación con Orden (una entrada pertenece a una orden)
    public function orden(): BelongsTo
    {
        return $this->belongsTo(Orden::class, 'orden_id');
    }

    // Relación muchos a muchos con Consumibles (a través de tbl_RelacionEntradaConsumible)
    public function consumibles(): BelongsToMany
    {
        return $this->belongsToMany(Consumible::class, 'tbl_RelacionEntradaConsumible', 'entrada_id', 'consumible_id');
    }

    // Relación muchos a muchos con Herramientas (a través de tbl_RelacionEntradaHerramientas)
    public function herramientas(): BelongsToMany
    {
        return $this->belongsToMany(Herramienta::class, 'tbl_RelacionEntradaHerramientas', 'entrada_id', 'herramienta_id');
    }
}
