<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banco extends Model
{
    use SoftDeletes;
    protected $table = 'bancos';
    protected $fillable = ['nombre', 'descripcion', 'creado_por'];
    protected $hidden = ['deleted_at'];

    public function cuentasBancarias()
    {
        return $this->hasMany(CuentaBancaria::class);
    }
}
