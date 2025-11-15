<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Departamento extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_departamentos';
    // asignacion en masa
    protected $fillable = ['departamento'];
    // Campos sensibles que NO deben asignarse en masa
    protected $guarded = ['id'];

    // Relación con Empleados (un departamento tiene muchos empleados)
    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class, 'departamentos_id');
    }
}
