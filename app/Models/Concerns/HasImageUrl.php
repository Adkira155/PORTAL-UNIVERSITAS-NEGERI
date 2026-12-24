<?php

namespace App\Models\Concerns;

use App\Support\ImageStorage;

trait HasImageUrl
{
    public function getImageUrlAttribute(): ?string
    {
        return ImageStorage::url($this->getAttribute('image'));
    }
}
