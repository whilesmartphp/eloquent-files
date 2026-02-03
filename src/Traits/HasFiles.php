<?php

namespace Whilesmart\Files\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Whilesmart\Files\Models\File;

trait HasFiles
{
    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'owner');
    }

    public function filesCount(): int
    {
        return $this->files()->count();
    }

    public function totalFilesSize(): int
    {
        return $this->files()->sum('size');
    }
}
