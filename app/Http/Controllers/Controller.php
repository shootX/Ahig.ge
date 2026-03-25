<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\OpenApi(
    openapi: '3.0.0',
    info: new OA\Info(title: 'Auto-History Hub API', version: '1.0.0'),
    servers: [
        new OA\Server(url: '/', description: 'Application root'),
    ],
)]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum',
)]
abstract class Controller
{
    //
}
