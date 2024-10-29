<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoFlujo extends Model
{
    use SoftDeletes;
    protected $table = 'tipos_flujos';
    protected $fillable = ['nombre', 'descripcion', 'creado_por'];
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function categorias()
    {
        return $this->hasMany(Categoria::class);
    }

}
