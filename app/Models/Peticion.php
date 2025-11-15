<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Peticion extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_peticiones';

    protected $fillable = [
        'num_peticion',
        'autorizo_id',
        'atendio_id',
        'recibio_id',
        'creo_id'
    ];

    protected $guarded = [
        'id',          // Clave primaria
    ];

    // Relación con Empleado como autorizador (una petición pertenece a un empleado que la autoriza)
    public function autorizador(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'autorizo_id');
    }

    // Relación con Empleado como atendiente (una petición pertenece a un empleado que la atiende)
    public function atendiente(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'atendio_id');
    }

    // Relación con Empleado como receptor (una petición pertenece a un empleado que la recibe)
    public function receptor(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'recibio_id');
    }

    // Relación con Empleado como creador (una petición pertenece a un empleado que la crea)
    public function creador(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'creo_id');
    }

    // Relación con Salidas (una petición tiene muchas salidas)
    public function salidas(): HasMany
    {
        return $this->hasMany(Salida::class, 'peticion_id');
    }

    // Relación con Devoluciones (una petición tiene muchas devoluciones)
    public function devoluciones(): HasMany
    {
        return $this->hasMany(Devolucion::class, 'peticion_id');
    }
}
