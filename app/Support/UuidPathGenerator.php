<?php

namespace App\Support;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

/**
 * Keeps files of unpublished decks from being guessable by their numeric id.
 */
class UuidPathGenerator implements PathGenerator
{
    public function getPath(Media $media): string
    {
        return "media/{$media->uuid}/";
    }

    public function getPathForConversions(Media $media): string
    {
        return "{$this->getPath($media)}conversions/";
    }

    public function getPathForResponsiveImages(Media $media): string
    {
        return "{$this->getPath($media)}responsive/";
    }
}
