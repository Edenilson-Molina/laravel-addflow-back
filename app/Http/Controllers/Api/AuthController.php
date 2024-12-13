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

        if (!$user || !Hash::check(request('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales proporcionadas no son correctas.'],
            ]);
        }

        throw_if(
            $user?->deleted_at !== null,
            AuthorizationException::class,
            'Su cuenta ha sido desactivada. Por favor, contacte al soporte para más información.'
        );

        // Generacion de token
        // - Se crea un token para el usuario
        // - Permisos: todos los permisos
        // - Expira en 24 horas
        return response()->json([
            'token' => $user->createToken('API Token', ['*'], now()->addMinutes(24 * 60))->plainTextToken,
            'user' => $user,
        ]);
    }

    public function logout(): JsonResponse
    {
        request()->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }
}
