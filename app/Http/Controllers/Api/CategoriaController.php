<?php

namespace App\Http\Controllers\Api;

use App\Models\Categoria;
use Orion\Http\Controllers\Controller;
use Orion\Http\Requests\Request;

class CategoriaController extends Controller
{
    protected $model = Categoria::class;
    protected $request = Request::class;
}
