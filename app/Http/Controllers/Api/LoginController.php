<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required|string',
        ]);

        $user = User::where(
            'email',
            $request->input('correo')
        )->first();

        if (
            !$user ||
            !Hash::check(
                $request->input('contraseña'),
                $user->password
            )
        ) {
            return response()->json([
                'message' => 'Credenciales inválidas',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return response()->json([
            'data' => [
                'atributos' => [
                    'id' => $user->id,
                    'nombre' => $user->name,
                    'correo' => $user->email,
                    'roles' => $user->getRoleNames(),
                ],
                'token' => $user->createToken(
                    'postman-' . $user->id
                )->plainTextToken,
            ],
        ], Response::HTTP_OK);
    }
}
