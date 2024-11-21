<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(): JsonResponse
    {
        request()->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', request('email'))->first();
        
        if(!$user || !Hash::check(request('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        throw_if(
            $user?->deleted_at !== null,
            AuthorizationException::class,
            'No tiene permiso para acceder al sistema.'
        );

        // Generacion de token
        // - Se crea un token para el usuario
        // - Permisos: todos los permisos
        // - Expira en 24 horas
        return response()->json([
            'token' => $user->createToken('API Token', ['*'], now()->addMinutes(24 * 60))->plainTextToken
        ]);
    }
}
