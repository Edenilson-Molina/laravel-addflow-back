<?php

namespace App\Http\Controllers;

use App\Models\Operacion;
use Orion\Http\Requests\Request;
use Orion\Http\Controllers\Controller;

class OperacionController extends Controller
{
    protected $model = Operacion::class;
    protected $request = Request::class;

    public function alwaysIncludes(): array
    {
        return ['cuentaBancaria', 'categoria'];
    }
}
