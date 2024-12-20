<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categoria extends Model
{
    use SoftDeletes;
    protected $table = 'categorias';
    protected $fillable = [
        'nombre', 
        'descripcion', 
        'estado',
        'es_entrada',
        'created_by',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'es_entrada' => 'boolean'
    ];

    public function operaciones():HasMany
    {
        return $this->hasMany(Transaccion::class);
    }
}
