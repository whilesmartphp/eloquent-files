<?php

namespace Whilesmart\Files\Interfaces;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Whilesmart\Files\Models\File;

#[OA\Schema(
    schema: 'File',
    properties: [
        new OA\Property(property: 'id', description: 'File ID', type: 'integer', example: 1),
        new OA\Property(property: 'filename', description: 'Generated filename', type: 'string', example: 'upload_123456_1234567890.jpg'),
        new OA\Property(property: 'original_name', description: 'Original filename', type: 'string', example: 'my-photo.jpg'),
        new OA\Property(property: 'mime_type', description: 'File MIME type', type: 'string', example: 'image/jpeg'),
        new OA\Property(property: 'size', description: 'File size in bytes', type: 'integer', example: 102400),
        new OA\Property(property: 'url', description: 'Public URL to access the file', type: 'string', example: 'https://example.com/storage/uploads/1/upload_123456.jpg'),
        new OA\Property(property: 'metadata', description: 'Additional metadata (e.g., image dimensions)', type: 'object', nullable: true, example: ['width' => 1920, 'height' => 1080]),
        new OA\Property(property: 'created_at', description: 'Creation timestamp', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', description: 'Last update timestamp', type: 'string', format: 'date-time'),
    ],
    type: 'object'
)]
#[OA\Tag(name: 'Files', description: 'File upload and management endpoints')]
interface FileControllerInterface
{
    #[OA\Get(
        path: '/files',
        summary: 'List all files owned by the authenticated user',
        security: [['sanctum' => []]],
        tags: ['Files'],
        parameters: [
            new OA\Parameter(
                name: 'per_page',
                description: 'Number of files per page',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', default: 20)
            ),
            new OA\Parameter(
                name: 'page',
                description: 'Page number',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', default: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of files',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(
                                    property: 'data',
                                    type: 'array',
                                    items: new OA\Items(ref: '#/components/schemas/File')
                                ),
                                new OA\Property(property: 'current_page', type: 'integer'),
                                new OA\Property(property: 'last_page', type: 'integer'),
                                new OA\Property(property: 'per_page', type: 'integer'),
                                new OA\Property(property: 'total', type: 'integer'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function index(Request $request): JsonResponse;

    #[OA\Post(
        path: '/files',
        summary: 'Upload a new file',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['file'],
                    properties: [
                        new OA\Property(
                            property: 'file',
                            type: 'string',
                            format: 'binary',
                            description: 'The file to upload'
                        ),
                    ]
                )
            )
        ),
        tags: ['Files'],
        responses: [
            new OA\Response(
                response: 201,
                description: 'File uploaded successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'File uploaded successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/File'),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function store(Request $request): JsonResponse;

    #[OA\Get(
        path: '/files/{id}',
        summary: 'Get a specific file',
        security: [['sanctum' => []]],
        tags: ['Files'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'File ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'File details',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', ref: '#/components/schemas/File'),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 403,
                description: 'Unauthorized',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'Not Found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function show(File $file, Request $request): JsonResponse;

    #[OA\Delete(
        path: '/files/{id}',
        summary: 'Delete a file',
        security: [['sanctum' => []]],
        tags: ['Files'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'File ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'File deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'File deleted successfully'),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 403,
                description: 'Unauthorized',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'Not Found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function destroy(File $file, Request $request): JsonResponse;
}
