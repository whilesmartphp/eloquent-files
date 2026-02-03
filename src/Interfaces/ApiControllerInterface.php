<?php

namespace Whilesmart\Files\Interfaces;

use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Components(
    securitySchemes: [
        new OA\SecurityScheme(
            securityScheme: 'bearerAuth',
            type: 'http',
            description: 'Bearer token authentication',
            scheme: 'bearer'
        ),
    ]
)]
interface ApiControllerInterface
{
    public function success($data = null, string $message = 'Operation successful', int $statusCode = 200): JsonResponse;

    #[OA\Schema(
        schema: 'ErrorResponse',
        properties: [
            new OA\Property(property: 'success', type: 'boolean', example: false),
            new OA\Property(property: 'message', type: 'string'),
            new OA\Property(
                property: 'errors',
                type: 'array',
                items: new OA\Items(type: 'object', additionalProperties: true)
            ),
        ],
        type: 'object'
    )]
    public function failure(string $message = 'Operation failed', int $statusCode = 400, array $errors = []): JsonResponse;
}
