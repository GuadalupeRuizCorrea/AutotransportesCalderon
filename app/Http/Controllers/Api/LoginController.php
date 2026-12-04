<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class LoginController extends Controller
{
    #[OA\Post(
        path: "/api/login",
        summary: "Iniciar sesión",
        tags: ["Auth"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(ref: "#/components/schemas/User")
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Inicio de sesión exitoso"
            ),
            new OA\Response(
                response: 401,
                description: "Credenciales inválidas"
            ),
            new OA\Response(
                response: 422,
                description: "Error de validación"
            )
        ]
    )]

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
