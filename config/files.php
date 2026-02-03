<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Storage Disk
    |--------------------------------------------------------------------------
    |
    | The filesystem disk to use for file storage.
    |
    */
    'disk' => env('FILES_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Upload Path
    |--------------------------------------------------------------------------
    |
    | The base path for uploads within the disk.
    |
    */
    'upload_path' => env('FILES_UPLOAD_PATH', 'uploads'),

    /*
    |--------------------------------------------------------------------------
    | Max File Size
    |--------------------------------------------------------------------------
    |
    | Maximum file size in kilobytes (default 5MB).
    |
    */
    'max_size' => env('FILES_MAX_SIZE', 5120),

    /*
    |--------------------------------------------------------------------------
    | Allowed Mimes
    |--------------------------------------------------------------------------
    |
    | Allowed mime types for upload. Use 'image' for all image types.
    |
    */
    'allowed_mimes' => env('FILES_ALLOWED_MIMES', 'image'),

    /*
    |--------------------------------------------------------------------------
    | Route Configuration
    |--------------------------------------------------------------------------
    |
    | Configure routing behavior for the files package.
    |
    */
    'register_routes' => env('FILES_REGISTER_ROUTES', true),
    'route_prefix' => env('FILES_ROUTE_PREFIX', 'api'),
    'route_middleware' => ['api', 'auth:sanctum'],

    /*
    |--------------------------------------------------------------------------
    | Owner Model
    |--------------------------------------------------------------------------
    |
    | The default owner model for files (typically User).
    |
    */
    'owner_model' => env('FILES_OWNER_MODEL', 'App\\Models\\User'),

    /*
    |--------------------------------------------------------------------------
    | Middleware Hooks
    |--------------------------------------------------------------------------
    |
    | Register middleware hook classes that implement MiddlewareHookInterface.
    | These hooks run before and after file operations (upload, delete, etc).
    |
    */
    'middleware_hooks' => [
        // \App\Hooks\FileUploadHook::class,
    ],
];
