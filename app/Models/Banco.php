<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banco extends Model
{
    use SoftDeletes;
    protected $table = 'bancos';
    protected $fillable = [
        'nombre', 
        'descripcion', 
        'created_by'
    ];

    public function cuentas():HasMany
    {
        return $this->hasMany(Cuenta::class);
    }
}
