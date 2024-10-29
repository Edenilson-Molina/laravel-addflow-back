<?php

namespace App\Http\Controllers;

use App\Models\TipoFlujo;
use Orion\Http\Controllers\Controller;
use Orion\Http\Requests\Request;

class TipoFlujoController extends Controller
{
    protected $model = TipoFlujo::class;
    protected $request = Request::class;
}
