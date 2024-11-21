<?php

namespace App\Http\Controllers\Api;

use App\Models\Transaccion;
use Orion\Http\Requests\Request;
use Orion\Http\Controllers\Controller;

class TransaccionController extends Controller
{
    protected $model = Transaccion::class;
    protected $request = Request::class;

    public function alwaysIncludes(): array
    {
        return ['cuenta', 'categoria'];
    }

    public function filterableBy() : array
    {
        return ['created_at'];
    }
}
