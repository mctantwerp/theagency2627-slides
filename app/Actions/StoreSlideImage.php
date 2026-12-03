<?php

namespace App\Actions;

use App\Models\Deck;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Spatie\Image\Enums\ImageDriver;
use Spatie\Image\Image as ImageFile;

class StoreSlideImage
{
    public function execute(Deck $deck, string $sourcePath, string $filename, string $alt): Image
    {
        if (blank($alt)) {
            throw new InvalidArgumentException('An image needs an alt text.');
        }

        $source = ImageFile::useImageDriver(ImageDriver::Gd)->loadFile($sourcePath);

        $image = new Image([
            'deck_id' => $deck->id,
            'name' => $this->uniqueName($deck, $filename),
            'alt' => trim($alt),
            'directory' => Str::random(32),
            'width' => $source->getWidth(),
            'height' => $source->getHeight(),
        ]);

        Storage::disk('public')->makeDirectory($image->path());

        foreach ($image->variantWidths() as $width) {
            ImageFile::useImageDriver(ImageDriver::Gd)
                ->loadFile($sourcePath)
                ->width($width)
                ->quality(82)
                ->save(Storage::disk('public')->path("{$image->path()}/{$width}.webp"));
        }

        $image->save();

        return $image;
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
