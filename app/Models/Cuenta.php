<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cuenta extends Model
{
    use SoftDeletes;
    protected $table = 'cuentas';
    protected $fillable = [
        'nombre',
        'tipo_cuenta_id', 
        'banco_id', 
        'numero_cuenta', 
        'saldo_inicial',
    ];

    public function tipoCuenta():BelongsTo
    {
        return $this->belongsTo(TipoCuenta::class);
    }

    public function banco():BelongsTo
    {
        return $this->belongsTo(Banco::class);
    }

    public function transacciones():HasMany
    {
        return $this->hasMany(Transaccion::class);
    }
}
