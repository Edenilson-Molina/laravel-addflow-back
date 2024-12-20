<?php

namespace App\Http\Controllers\Api;

use App\Models\Transaccion;
use App\Models\Categoria;
use Orion\Http\Requests\Request;
use Orion\Http\Controllers\Controller;

use function Pest\Laravel\get;

class TransaccionController extends Controller
{
    protected $model = Transaccion::class;
    protected $request = Request::class;

    public function alwaysIncludes(): array
    {
        return ['cuenta', 'categoria'];
    }

    public function filterableBy(): array
    {
        return [
            'categoria_id',
            'created_at',
        ];
    }

    public function getTotalByDate(Request $request)
    {
        $date = $request->input('date');
        $date = \Carbon\Carbon::parse($date)->format('Y-m-d');

        $ingresos = Transaccion::whereDate('transacciones.created_at', $date)
            ->where('transacciones.estado', true)
            ->join('categorias', 'transacciones.categoria_id', '=', 'categorias.id')
            ->where('categorias.es_entrada', true)
            ->sum('transacciones.monto');

        $egresos = Transaccion::whereDate('transacciones.created_at', $date)
            ->where('transacciones.estado', true)
            ->join('categorias', 'transacciones.categoria_id', '=', 'categorias.id')
            ->where('categorias.es_entrada', false)
            ->sum('transacciones.monto');

        return response()->json([
            'date' => $date,
            'total_ingresos' => $ingresos,
            'total_egresos' => $egresos,
        ]);
    }
}
