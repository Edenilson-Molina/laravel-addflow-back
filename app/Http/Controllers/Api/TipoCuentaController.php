<?php

namespace App\Http\Controllers\Api;

use App\Models\TipoCuenta;
use Orion\Http\Controllers\Controller;
use Orion\Http\Requests\Request;

class TipoCuentaController extends Controller
{
    protected $model = TipoCuenta::class;
    protected $request = Request::class;
}
