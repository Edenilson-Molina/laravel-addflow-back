<?php

namespace App\Http\Controllers\Api;

use App\Models\FlujoCajaDiario;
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
}
