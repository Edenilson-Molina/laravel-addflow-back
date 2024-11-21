<?php

namespace App\Http\Controllers\Api;

use App\Models\Banco;
use Orion\Concerns\DisablePagination;
use Orion\Http\Controllers\Controller;
use Orion\Http\Requests\Request;

class BancoController extends Controller
{
    use DisablePagination;
    
    protected $model = Banco::class;
    protected $request = Request::class;
}
