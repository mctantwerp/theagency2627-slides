<?php

namespace App\Models;

use Database\Factories\ImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['deck_id', 'name', 'alt', 'directory', 'width', 'height'])]
class Image extends Model
{
    /** @use HasFactory<ImageFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::deleted(function (Image $image): void {
            Storage::disk('public')->deleteDirectory($image->path());
        });
    }

    /** @return BelongsTo<Deck, $this> */
    public function deck(): BelongsTo
    {
        return $this->belongsTo(Deck::class);
    }

    public function path(): string
    {
        return "slide-images/{$this->directory}";
    }

    /**
     * The variants follow from the original width, so they are not stored.
     *
     * @return list<int>
     */
    public function variantWidths(): array
    {
        $largest = min($this->width, 1920);
        $smaller = array_values(array_filter([640, 1280], fn (int $width): bool => $width < $largest));

        return [...$smaller, $largest];
    }

    public function url(?int $width = null): string
    {
        $width ??= min($this->width, 1920);

        return Storage::disk('public')->url("{$this->path()}/{$width}.webp");
    }

    public function srcset(): string
    {
        return implode(', ', array_map(
            fn (int $width): string => "{$this->url($width)} {$width}w",
            $this->variantWidths(),
        ));
    }

    public function markdown(): string
    {
        return "![{$this->alt}](media:{$this->name})";
    }
}
