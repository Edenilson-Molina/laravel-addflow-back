<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlujoCajaDiario extends Model
{
    use SoftDeletes;
    protected $table = 'flujos_caja_diarios';
    protected $fillable = [
        'ingresos_totales',
        'egresos_totales',
        'saldo_inicial', 
        'saldo_final', 
        'nota',
    ];

    public function transacciones():HasMany
    {
        return $this->hasMany(Transaccion::class);
    }
}
