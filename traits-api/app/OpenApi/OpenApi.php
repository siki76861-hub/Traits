<?php
namespace App\OpenApi;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Traits API",
    description: "Laravel API using Traits + Sanctum"
)]

#[OA\Server(
    url: "http://127.0.0.1:8000",
    description: "Local server"
)]

#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer"
)]
class OpenApi {}
