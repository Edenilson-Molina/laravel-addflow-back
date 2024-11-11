<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CuentaBancaria extends Model
{
    use SoftDeletes;
    protected $table = 'cuentas_bancarias';
    protected $fillable = ['numero_cuenta', 'saldo', 'tipo_cuenta_id', 'banco_id', 'creado_por'];
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function tipoCuenta()
    {
        return $this->belongsTo(TipoCuenta::class);
    }

    public function banco()
    {
        return $this->belongsTo(Banco::class);
    }

    public function operaciones()
    {
        return $this->hasMany(Operacion::class);
    }
}
