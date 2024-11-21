<?php

namespace App\Http\Controllers\Api;

use App\Models\Cuenta;
use Orion\Concerns\DisablePagination;
use Orion\Http\Controllers\Controller;
use Orion\Http\Requests\Request;

class CuentaController extends Controller
{
    use DisablePagination;
    
    protected $model = Cuenta::class;
    protected $request = Request::class;

    public function alwaysIncludes(): array
    {
        return ['tipoCuenta', 'banco'];
    }

}
