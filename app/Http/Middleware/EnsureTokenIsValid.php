<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTokenIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica si el encabezado de autorización está presente
        if (!$request->hasHeader('Authorization')) {
            return response()->json(['error' => 'Token no proporcionado'], 401);
        }

        // Intenta autenticar al usuario
        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json(['error' => 'Acceso denegado'], 401);
        }

        return $next($request);
    }
}
