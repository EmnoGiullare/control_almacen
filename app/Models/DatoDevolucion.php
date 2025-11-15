<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DatoDevolucion extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_datosdevolucion';

    // asignacion en masa
    protected $fillable = ['notas', 'devolucion_id ', ' salida_id '];
    // Campos sensibles que NO deben asignarse en masa
    protected $guarded = ['id',];

    // Relación con Devolucion (un dato de devolución pertenece a una devolución)
    public function devolucion(): BelongsTo
    {
        return $this->belongsTo(Devolucion::class, 'devolucion_id');
    }

    // Relación con Salida (un dato de devolución pertenece a una salida)
    public function salida(): BelongsTo
    {
        return $this->belongsTo(Salida::class, 'salida_id');
    }
}
