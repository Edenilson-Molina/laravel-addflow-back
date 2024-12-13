<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaccion extends Model
{
    use SoftDeletes;
    protected $table = 'transacciones';
    protected $fillable = [
        'descripcion', 
        'monto', 
        'cuenta_id', 
        'categoria_id',
        'flujo_caja_diario_id',
        'remitido_a', 
        'estado',
        'comprobante',
    ];
    
    protected $casts = [
        'estado' => 'boolean',
    ];

    public function cuenta()
    {
        return $this->belongsTo(Cuenta::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function flujoCajaDiario()
    {
        return $this->belongsTo(FlujoCajaDiario::class);
    }
}
