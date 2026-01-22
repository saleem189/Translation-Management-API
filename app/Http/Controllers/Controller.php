<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponse;
use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Translation Management API",
    version: "1.0.0",
    description: "High-performance Translation Management System API for 100k+ records",
    contact: new OA\Contact(email: "support@example.com")
)]
#[OA\Server(
    url: "/api/v1",
    description: "Local API Server"
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT"
)]
#[OA\Schema(
    schema: "ErrorResponse",
    properties: [
        new OA\Property(property: "status", type: "string", example: "error"),
        new OA\Property(property: "code", type: "integer", example: 401),
        new OA\Property(property: "message", type: "string", example: "Error description")
    ]
)]
#[OA\Schema(
    schema: "ValidationErrorResponse",
    properties: [
        new OA\Property(property: "status", type: "string", example: "error"),
        new OA\Property(property: "code", type: "integer", example: 422),
        new OA\Property(property: "message", type: "string", example: "Validation failed"),
        new OA\Property(
            property: "errors",
            type: "object",
            additionalProperties: new OA\AdditionalProperties(type: "array", items: new OA\Items(type: "string")),
            example: ["field" => ["The field is required."]]
        )
    ]
)]
abstract class Controller
{
    use ApiResponse;
}
