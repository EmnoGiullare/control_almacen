<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empleado extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_empleados';
    // asignacion en masa
    protected $fillable = [
        'nombre',
        'rol_id',
        'departamentos_id',
        'turno_id',
        'user_id'
    ];
    // Campos sensibles que NO deben asignarse en masa
    protected $guarded = [
        'id'
    ];

    // Relación uno a uno con User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    // Relación con Rol (un empleado pertenece a un rol)
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    // Relación con Departamento (un empleado pertenece a un departamento)
    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'departamentos_id');
    }

    // Relación con Turno (un empleado pertenece a un turno)
    public function turno(): BelongsTo
    {
        return $this->belongsTo(Turno::class, 'turno_id');
    }

    // Relación con Ordenes (un empleado tiene muchas órdenes)
    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'empleado_id');
    }

    // Relación con Peticiones como autorizador (un empleado autoriza muchas peticiones)
    public function peticionesAutorizadas(): HasMany
    {
        return $this->hasMany(Peticion::class, 'autorizo_id');
    }

    // Relación con Peticiones como atendiente (un empleado atiende muchas peticiones)
    public function peticionesAtendidas(): HasMany
    {
        return $this->hasMany(Peticion::class, 'atendio_id');
    }

    // Relación con Peticiones como receptor (un empleado recibe muchas peticiones)
    public function peticionesRecibidas(): HasMany
    {
        return $this->hasMany(Peticion::class, 'recibio_id');
    }

    // Relación con Peticiones como creador (un empleado crea muchas peticiones)
    public function peticionesCreadas(): HasMany
    {
        return $this->hasMany(Peticion::class, 'creo_id');
    }

    // Relación con Devoluciones como autorizador (un empleado autoriza muchas devoluciones)
    public function devolucionesAutorizadas(): HasMany
    {
        return $this->hasMany(Devolucion::class, 'autorizo_id');
    }

    // Relación con Devoluciones como atendiente (un empleado atiende muchas devoluciones)
    public function devolucionesAtendidas(): HasMany
    {
        return $this->hasMany(Devolucion::class, 'atendio_id');
    }

    // Relación con Devoluciones como receptor (un empleado recibe muchas devoluciones)
    public function devolucionesRecibidas(): HasMany
    {
        return $this->hasMany(Devolucion::class, 'regreso_id');
    }
}
