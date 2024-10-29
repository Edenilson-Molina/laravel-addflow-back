<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Categoria extends Model
{
    use SoftDeletes;

    protected $table = 'categorias';
    protected $fillable = ['tipo_flujo_id', 'nombre', 'descripcion', 'creado_por'];
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function tipoFlujo(): BelongsTo
    {
        return $this->belongsTo(TipoFlujo::class);
    }

    public function operaciones()
    {
        return $this->hasMany(Operacion::class);
    }
}
