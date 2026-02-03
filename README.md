# Eloquent Files

File upload and management package for Laravel applications.

## Installation

```bash
composer require whilesmart/eloquent-files
```

## Configuration

Publish the configuration file:

```bash
php artisan vendor:publish --tag=files-config
```

### Configuration Options

```php
return [
    'disk' => 'public',           // Storage disk
    'upload_path' => 'uploads',   // Base path for uploads
    'max_size' => 5120,           // Max file size in KB (5MB)
    'allowed_mimes' => 'image',   // Allowed mime types
    'register_routes' => true,    // Auto-register routes
    'route_prefix' => 'api',      // Route prefix
    'route_middleware' => ['api', 'auth:sanctum'],
];
```

## Usage

### Adding Files to a Model

Add the `HasFiles` trait to any model that should own files:

```php
use Whilesmart\Files\Traits\HasFiles;

class User extends Authenticatable
{
    use HasFiles;
}
```

### API Endpoints

When routes are registered, the following endpoints are available:

- `GET /api/files` - List files for authenticated user
- `POST /api/files` - Upload a file
- `GET /api/files/{id}` - Get file details
- `DELETE /api/files/{id}` - Delete a file

### Uploading Files

```bash
curl -X POST /api/files \
  -H "Authorization: Bearer {token}" \
  -F "file=@image.jpg"
```

### Response Format

```json
{
  "success": true,
  "data": {
    "id": 1,
    "filename": "upload_abc123_1234567890.jpg",
    "original_name": "image.jpg",
    "url": "http://example.com/storage/uploads/1/upload_abc123.jpg",
    "mime_type": "image/jpeg",
    "size": 102400,
    "metadata": {
      "width": 1920,
      "height": 1080
    },
    "created_at": "2024-01-01T00:00:00Z"
  }
}
```

### Using the File Model Directly

```php
use Whilesmart\Files\Models\File;

// Get user's files
$files = File::ownedBy($user)->get();

// Delete a file (removes from storage and database)
$file->deleteFile();

// Check ownership
if ($file->isOwnedBy($user)) {
    // ...
}
```

## Testing

```bash
composer test
```

## License

MIT
