<?php

namespace App\Actions;

use App\Models\Deck;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Spatie\Image\Enums\ImageDriver;
use Spatie\Image\Image;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class StoreSlideImage
{
    public function execute(Deck $deck, string $sourcePath, string $filename, string $alt): Media
    {
        if (blank($alt)) {
            throw new InvalidArgumentException('An image needs an alt text.');
        }

        $source = Image::useImageDriver(ImageDriver::Gd)->loadFile($sourcePath);
        $name = $this->uniqueName($deck, $filename);

        return $deck
            ->addMedia($sourcePath)
            ->preservingOriginal()
            ->usingName($name)
            ->usingFileName($name)
            ->withCustomProperties([
                'alt' => trim($alt),
                'width' => $source->getWidth(),
                'height' => $source->getHeight(),
            ])
            ->toMediaCollection('images');
    }

    private function uniqueName(Deck $deck, string $filename): string
    {
        $base = Str::slug(pathinfo($filename, PATHINFO_FILENAME)) ?: 'afbeelding';
        $extension = Str::lower(pathinfo($filename, PATHINFO_EXTENSION));
        $name = "{$base}.{$extension}";
        $suffix = 1;

        while ($deck->images()->where('name', $name)->exists()) {
            $suffix++;
            $name = "{$base}-{$suffix}.{$extension}";
        }

        return $name;
    }
}
