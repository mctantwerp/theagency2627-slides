<?php

namespace App\Actions;

use App\Models\Deck;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class StoreSlideImageContents
{
    public function __construct(
        private readonly StoreSlideImage $storeSlideImage,
    ) {}

    /**
     * Stores an image that arrives as bytes: the type comes from the content, never from the file name.
     */
    public function execute(Deck $deck, string $contents, string $filename, string $alt): Media
    {
        if (strlen($contents) > 10 * 1024 * 1024) {
            $this->refuse('De afbeelding is groter dan 10 MB.');
        }

        $info = @getimagesizefromstring($contents);
        $extensions = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        $extension = $info ? ($extensions[$info[2]] ?? null) : null;

        if (! $info || ! $extension) {
            $this->refuse('Alleen jpg, png en webp worden ondersteund.');
        }

        if (max($info[0], $info[1]) > 6000) {
            $this->refuse('De afbeelding is breder of hoger dan 6000 pixels.');
        }

        $path = (string) tempnam(sys_get_temp_dir(), 'slide');

        try {
            file_put_contents($path, $contents);

            return $this->storeSlideImage->execute($deck, $path, pathinfo($filename, PATHINFO_FILENAME).".{$extension}", $alt);
        } finally {
            @unlink($path);
        }
    }

    private function refuse(string $message): never
    {
        throw ValidationException::withMessages(['image' => $message]);
    }
}
