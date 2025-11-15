<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;


class Salida extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_salidas';

    protected $fillable = [
        'cantidad',
        'notas',
        'peticion_id',
    ];

    protected $guarded = [
        'id',
    ];

    // Relación con Peticion (una salida pertenece a una petición)
    public function peticion(): BelongsTo
    {
        return $this->belongsTo(Peticion::class, 'peticion_id');
    }

    // Relación muchos a muchos con Consumibles (a través de tbl_RelacionSalidaConsumible)
    public function consumibles(): BelongsToMany
    {
        return $this->belongsToMany(Consumible::class, 'tbl_RelacionSalidaConsumible', 'salida_id', 'consumible_id');
    }

    // Relación muchos a muchos con Herramientas (a través de tbl_RelacionSalidaHerramientas)
    public function herramientas(): BelongsToMany
    {
        return $this->belongsToMany(Herramienta::class, 'tbl_RelacionSalidaHerramientas', 'salida_id', 'herramienta_id');
    }
}
