<?php

namespace Whilesmart\Files\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;
use Whilesmart\Files\Database\Factories\FileFactory;

class File extends Model
{
    use HasFactory;

    protected static function newFactory(): FileFactory
    {
        return FileFactory::new();
    }

    protected $fillable = [
        'owner_id',
        'owner_type',
        'filename',
        'original_name',
        'path',
        'disk',
        'mime_type',
        'size',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'size' => 'integer',
    ];

    protected $appends = ['url'];

    protected $hidden = ['path', 'disk', 'owner_id', 'owner_type'];

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    public function deleteFile(): bool
    {
        if (Storage::disk($this->disk)->exists($this->path)) {
            Storage::disk($this->disk)->delete($this->path);
        }

        return $this->delete();
    }

    public function scopeOwnedBy($query, $owner)
    {
        return $query->where('owner_type', get_class($owner))
            ->where('owner_id', $owner->id);
    }

    public function isOwnedBy($owner): bool
    {
        return $this->owner_id === $owner->id
            && $this->owner_type === get_class($owner);
    }
}
