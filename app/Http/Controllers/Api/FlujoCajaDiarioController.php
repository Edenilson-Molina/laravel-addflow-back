<?php

namespace App\Http\Controllers\Api;

use App\Models\FlujoCajaDiario;
use App\Models\Transaccion;
use Illuminate\Http\JsonResponse;
use Orion\Http\Controllers\Controller;
use Orion\Http\Requests\Request;

class FlujoCajaDiarioController extends Controller
{
    protected $model = FlujoCajaDiario::class;
    protected $request = Request::class;

    public function alwaysIncludes(): array
    {
        return ['transacciones'];
    }

    public function getSaldoHistorico(): JsonResponse
    {
        $saldoHistorico = FlujoCajaDiario::select('id', 'saldo_final', 'created_at')
            ->where('nota', 'Saldo historico')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($saldoHistorico);
    }

    public function updateSaldoHistorico(int $id): JsonResponse
    {
        $flujoCajaDiario = FlujoCajaDiario::find($id);
        $flujoCajaDiario->saldo_final = request('saldo_final');
        $flujoCajaDiario->save();

        return response()->json($flujoCajaDiario);
    }

    public function getFlujoCajaDiario(): JsonResponse
    {
        $date = request('date');
        $date = \Carbon\Carbon::parse($date)->format('Y-m-d');
        $flujoCajaDiario = FlujoCajaDiario::whereDate('created_at', $date)->first();

        $flujoDiarioAnterior = FlujoCajaDiario::whereDate('created_at', '<', $date)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$flujoDiarioAnterior) {
            return response()->json(['message' => 'No existe un flujo diario anterior'], 404);
        }
        $saldoInicial = $flujoDiarioAnterior->saldo_final;

        $ingresos = $this->obtenerMontoTransacciones($date, true);

        $egresos = $this->obtenerMontoTransacciones($date, false);
        
        if (!$flujoCajaDiario) { 
            $flujoCajaDiario = new FlujoCajaDiario();
            $flujoCajaDiario->ingresos_totales = $ingresos;
            $flujoCajaDiario->egresos_totales = $egresos;
            $flujoCajaDiario->saldo_inicial = $saldoInicial;
            $flujoCajaDiario->saldo_final = number_format($saldoInicial + $ingresos - $egresos, 2, '.', '');
            $flujoCajaDiario->nota = 'Saldo diario';
            $flujoCajaDiario->created_at = $date;
            $flujoCajaDiario->created_by = request()->user()->id;
            $flujoCajaDiario->save();
        }else{
            $flujoCajaDiario->ingresos_totales = $ingresos;
            $flujoCajaDiario->egresos_totales = $egresos;
            $flujoCajaDiario->saldo_inicial = $saldoInicial;
            $flujoCajaDiario->saldo_final = number_format($saldoInicial + $ingresos - $egresos, 2, '.', '');
            $flujoCajaDiario->save();
        }

        $totalesByCategories = Transaccion::whereDate('transacciones.created_at', $date)
            ->where('transacciones.estado', true)
            ->join('categorias', 'transacciones.categoria_id', '=', 'categorias.id')
            ->select('categorias.id','categorias.nombre', 'categorias.es_entrada')
            ->selectRaw('sum(transacciones.monto) as total')
            ->groupBy('categorias.id','categorias.nombre', 'categorias.es_entrada')->get();

        return response()->json([
            "flujoCajaDiario" => $flujoCajaDiario,
            "totalesByCategories" => $totalesByCategories
        ]);
    }

    // Función para obtener los totales de ingresos y egresos por fecha
    private function obtenerMontoTransacciones($date, $esEntrada) {
        return Transaccion::whereDate('transacciones.created_at', $date)
            ->where('transacciones.estado', true)
            ->join('categorias as c', 'transacciones.categoria_id', '=', 'c.id')
            ->where('c.es_entrada', $esEntrada)
            ->sum('transacciones.monto');
    }
}
