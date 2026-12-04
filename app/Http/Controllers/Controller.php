<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Autotransportes Calderón API",
    description: "Documentación de la API de Autotransportes Calderón"
)]

#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    scheme: "bearer",
    bearerFormat: "token",
    in: "header",
    name: "Authorization"
)]

#[OA\Server(
    url: "http://localhost:8000",
    description: "Servidor de desarrollo local"
)]

abstract class Controller
{
    //
}