<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Turno extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_turnos';
    // asignacion en masa
    protected $fillable = ['turno'];
    // Campos sensibles que NO deben asignarse en masa
    protected $guarded = ['id'];

    // Relación con Empleados (un turno tiene muchos empleados)
    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class, 'turno_id');
    }
}
