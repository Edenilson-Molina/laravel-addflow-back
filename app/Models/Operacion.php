<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Operacion extends Model
{
    use SoftDeletes;
    protected $table = 'operaciones';
    protected $fillable = ['cuenta_bancaria_id', 'categoria_id', 'monto', 'descripcion', 'creado_por'];
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    public function cuentaBancaria()
    {
        return $this->belongsTo(CuentaBancaria::class);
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
