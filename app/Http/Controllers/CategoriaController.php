<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Orion\Http\Controllers\Controller;
use Orion\Http\Requests\Request;

class CategoriaController extends Controller
{
    protected $model = Categoria::class;
    protected $request = Request::class;

    public function alwaysIncludes(): array
    {
        return ['tipoFlujo'];
    }
}
