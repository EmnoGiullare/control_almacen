<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Herramienta extends Model
{
    //
    use SoftDeletes; // Habilitar eliminación suave

    // Ajuste nombre de la tabla
    protected $table = 'tbl_herramientas';
    protected $fillable = [
        'folio',    // Número de folio único
        'nueva',    // Indica si la herramienta es nueva
        'prestada', // Indica si la herramienta está prestada
        'medida',   // Medida de la herramienta
        'unidad_id', // Clave foránea (no debe asignarse en masa directamente)
        'marca_id',  // Clave foránea (no debe asignarse en masa directamente)
        'modelo_id', // Clave foránea (no debe asignarse en masa directamente)
    ];

    protected $guarded = [
        'id',       // Clave primaria
    ];


    // Relación con UnidadMedida (una herramienta pertenece a una unidad de medida)
    public function unidad(): BelongsTo
    {
        return $this->belongsTo(UnidadMedida::class, 'unidad_id');
    }

    // Relación con Marca (una herramienta pertenece a una marca)
    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class, 'marca_id');
    }

    // Relación con nombre (una herramienta pertenece a una marca)
    public function nombre(): BelongsTo
    {
        return $this->belongsTo(Marca::class, 'nombre_id');
    }

    // Relación con Modelo (una herramienta pertenece a un modelo)
    public function modelo(): BelongsTo
    {
        return $this->belongsTo(Modelo::class, 'modelo_id');
    }

    // Relación muchos a muchos con Entradas (a través de tbl_RelacionEntradaHerramientas)
    public function entradas(): BelongsToMany
    {
        return $this->belongsToMany(Entrada::class, 'tbl_RelacionEntradaHerramientas', 'herramienta_id', 'entrada_id');
    }

    // Relación muchos a muchos con Salidas (a través de tbl_RelacionSalidaHerramientas)
    public function salidas(): BelongsToMany
    {
        return $this->belongsToMany(Salida::class, 'tbl_RelacionSalidaHerramientas', 'herramienta_id', 'salida_id');
    }
}
