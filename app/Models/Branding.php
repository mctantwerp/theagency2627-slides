<?php

namespace App\Models;

use Database\Factories\BrandingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable(['name', 'header_text', 'watermark_text', 'is_default'])]
class Branding extends Model implements HasMedia
{
    /** @use HasFactory<BrandingFactory> */
    use HasFactory;

    use InteractsWithMedia;

    protected static function booted(): void
    {
        static::saved(function (Branding $branding): void {
            if ($branding->is_default) {
                Branding::whereKeyNot($branding->id)->where('is_default', true)->update(['is_default' => false]);
            }

            request()->attributes->remove('default_branding');
        });

        static::deleting(function (Branding $branding): void {
            if (! $branding->canBeDeleted()) {
                throw new LogicException('The default branding and brandings in use cannot be deleted.');
            }
        });
    }

    /**
     * The branding for courses without a choice, looked up once per request.
     */
    public static function default(): Branding
    {
        $attributes = request()->attributes;

        if (! $attributes->has('default_branding')) {
            $attributes->set(
                'default_branding',
                Branding::where('is_default', true)->with(['colors', 'media'])->first() ?? self::builtIn(),
            );
        }

        return $attributes->get('default_branding');
    }

    /** Used while nothing has been seeded yet. */
    private static function builtIn(): Branding
    {
        $branding = new Branding([
            'name' => 'Karel de Grote Hogeschool',
            'header_text' => 'Multimedia & Creatieve Technologie',
            'watermark_text' => 'KdG',
        ]);

        $branding->setRelation('colors', $branding->newCollection());

        return $branding;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    /** @return HasMany<BrandingColor, $this> */
    public function colors(): HasMany
    {
        return $this->hasMany(BrandingColor::class)->orderBy('position')->orderBy('id');
    }

    /** @return HasMany<Course, $this> */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function registerMediaCollections(): void
    {
        foreach (['logo', 'logo_inverse', 'title_font', 'body_font'] as $collection) {
            $this->addMediaCollection($collection)->singleFile();
        }
    }

    public function canBeDeleted(): bool
    {
        if ($this->is_default) {
            return false;
        }

        return $this->courses()->doesntExist();
    }

    public function logoUrl(bool $onDark): ?string
    {
        if (! $this->exists) {
            return asset($onDark ? 'images/kdg/logo-white.png' : 'images/kdg/logo-black.png');
        }

        return $this->getFirstMedia($onDark ? 'logo_inverse' : 'logo')?->getUrl();
    }

    /** The CSS family name of an uploaded font, or null to keep the default font. */
    public function fontFamily(string $collection): ?string
    {
        if (! $this->exists) {
            return null;
        }

        if (! $this->getFirstMedia($collection)) {
            return null;
        }

        $role = str_replace('_font', '', $collection);

        return "brand-{$this->id}-{$role}";
    }
}
