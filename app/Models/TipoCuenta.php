<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoCuenta extends Model
{
    use SoftDeletes;
    protected $table = 'tipos_cuentas';
    protected $fillable = ['nombre', 'creado_por'];
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function cuentasBancarias()
    {
        return $this->hasMany(CuentaBancaria::class);
    }
}
