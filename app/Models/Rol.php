<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rol extends Model
{
    // Habilitar eliminación suave
    use SoftDeletes;

    // Ajuste nombre de la tabla
    protected $table = 'tbl_roles';

    // asignacion en masa
    protected $fillable = ['rol'];
    // Campos sensibles que NO deben asignarse en masa
    protected $guarded = ['id'];

    // Relación con Empleados (un rol tiene muchos empleados)
    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class, 'rol_id');
    }
}
