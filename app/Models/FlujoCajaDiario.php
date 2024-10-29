<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlujoCajaDiario extends Model
{
    use SoftDeletes;
    protected $table = 'flujos_caja_diarios';
    protected $fillable = ['saldo_inicial', 'saldo_final', 'creado_por'];

    public function operaciones()
    {
        return $this->hasMany(Operacion::class);
    }
}
