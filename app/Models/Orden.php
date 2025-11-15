<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Orden extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_ordenes';

    protected $fillable = [
        'num_orden',
        'empleado_id',
    ];

    protected $guarded = [
        'id',          // Clave primaria

    ];

    // Relación con Empleado (una orden pertenece a un empleado)
    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    // Relación con Entradas (una orden tiene muchas entradas)
    public function entradas(): HasMany
    {
        return $this->hasMany(Entrada::class, 'orden_id');
    }
}
