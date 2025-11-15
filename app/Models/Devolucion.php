<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Devolucion extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_devoluciones';

    protected $fillable = [
        'autorizo_id',
        'atendio_id',
        'regreso_id',
        'peticion_id'
    ];

    // Campos sensibles que NO deben asignarse en masa
    protected $guarded = [
        'id',
    ];

    // Relación con Empleado como autorizador (una devolución pertenece a un empleado que la autoriza)
    public function autorizador(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'autorizo_id');
    }

    // Relación con Empleado como atendiente (una devolución pertenece a un empleado que la atiende)
    public function atendiente(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'atendio_id');
    }

    // Relación con Empleado como receptor (una devolución pertenece a un empleado que la recibe)
    public function receptor(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'regreso_id');
    }

    // Relación con Peticion (una devolución pertenece a una petición)
    public function peticion(): BelongsTo
    {
        return $this->belongsTo(Peticion::class, 'peticion_id');
    }

    // Relación con DatosDevolucion (una devolución tiene muchos datos de devolución)
    public function datosDevolucion(): HasMany
    {
        return $this->hasMany(DatoDevolucion::class, 'devolucion_id');
    }
}
