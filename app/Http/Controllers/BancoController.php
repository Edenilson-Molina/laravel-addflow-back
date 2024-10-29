<?php

namespace App\Http\Controllers;

use App\Models\Banco;
use Orion\Http\Controllers\Controller;
use Orion\Http\Requests\Request;

class BancoController extends Controller
{
    protected $model = Banco::class;
    protected $request = Request::class;
}
