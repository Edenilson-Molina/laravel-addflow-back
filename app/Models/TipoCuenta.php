<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoCuenta extends Model
{
    use SoftDeletes;
    protected $table = 'tipo_cuentas';
    protected $fillable = [
        'nombre', 
        'descripcion',
    ];

    public function cuentas():HasMany
    {
        return $this->hasMany(Cuenta::class);
    }
}
