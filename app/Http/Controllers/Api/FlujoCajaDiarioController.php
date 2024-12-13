<?php

namespace App\Http\Controllers\Api;

use App\Models\FlujoCajaDiario;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Js;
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
}
