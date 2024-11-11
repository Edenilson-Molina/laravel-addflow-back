<?php

namespace App\Http\Controllers;

use App\Models\CuentaBancaria;
use Orion\Concerns\DisablePagination;
use Orion\Http\Controllers\Controller;
use Orion\Http\Requests\Request;

class CuentaBancariaController extends Controller
{
    use DisablePagination;
    
    protected $model = CuentaBancaria::class;
    protected $request = Request::class;

    public function alwaysIncludes(): array
    {
        return ['tipoCuenta', 'banco'];
    }

}
