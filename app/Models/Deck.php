<?php

namespace App\Models;

use App\Mcp\McpViewer;
use App\Models\Concerns\Searchable;
use Database\Factories\DeckFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/** @property Carbon|null $published_at */
#[Fillable(['course_id', 'title', 'slug', 'label', 'intro', 'version_major', 'version_minor', 'version_patch', 'published_at'])]
class Deck extends Model implements HasMedia
{
    /** @use HasFactory<DeckFactory> */
    use HasFactory;

    use InteractsWithMedia;
    use Searchable;

    /** @var array<string, int> */
    protected $attributes = [
        'version_major' => 1,
        'version_minor' => 0,
        'version_patch' => 0,
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('web')
            ->performOnCollections('images')
            ->withResponsiveImages()
            ->nonQueued()
            ->fit(Fit::Max, 1920, 6000)
            ->format('webp')
            ->quality(82);
    }

    /** @return MorphMany<Media, $this> */
    public function images(): MorphMany
    {
        return $this->media()->where('collection_name', 'images');
    }

    /** @return HasOne<Slide, $this> */
    public function coverSlide(): HasOne
    {
        return $this->hasOne(Slide::class)->ofMany('position', 'min');
    }

    /** @return BelongsTo<Course, $this> */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /** @return BelongsToMany<Topic, $this> */
    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class);
    }

    /** @return HasMany<Slide, $this> */
    public function slides(): HasMany
    {
        return $this->hasMany(Slide::class)->orderBy('position');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** @param Builder<Deck> $query */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('published_at', '<=', now());
    }

    /**
     * Not yet visible to students.
     *
     * @param  Builder<Deck>  $query
     */
    #[Scope]
    protected function draft(Builder $query): void
    {
        $query->where(function (Builder $either): void {
            $either->whereNull('published_at')->orWhere('published_at', '>', now());
        });
    }

    /**
     * Drafts, and decks that have nothing to show.
     *
     * @param  Builder<Deck>  $query
     */
    #[Scope]
    protected function needingAttention(Builder $query): void
    {
        $query->where(function (Builder $either): void {
            /** @var Builder<Deck> $either */
            $either->draft()->orWhereDoesntHave('slides');
        });
    }

    /**
     * Everything a deck card needs.
     *
     * @param  Builder<Deck>  $query
     */
    #[Scope]
    protected function forCatalog(Builder $query): void
    {
        $query->published()
            ->with(['course.branding.colors', 'course.branding.media', 'topics', 'coverSlide.layout'])
            ->withCount('slides')
            ->orderBy('title');
    }

    /** @param Builder<Deck> $query */
    #[Scope]
    protected function taggedWith(Builder $query, Topic $topic): void
    {
        $query->whereRelation('topics', 'topics.id', $topic->id);
    }

    /**
     * Every word has to appear in the deck itself or in one of its topics.
     *
     * @param  Builder<Deck>  $query
     * @param  list<string>  $words
     */
    #[Scope]
    protected function matching(Builder $query, array $words): void
    {
        foreach ($words as $word) {
            $query->where(function (Builder $either) use ($word): void {
                /** @var Builder<Deck> $either */
                $this->orWhereContains($either, ['title', 'intro', 'label'], $word);

                $either->orWhereHas('topics', function (Builder $topics) use ($word): void {
                    /** @var Builder<Topic> $topics */
                    $topics->matching([$word]);
                });
            });
        }
    }

    /**
     * What the current MCP client may see: everything for the admin, published decks for the rest.
     *
     * @param  Builder<Deck>  $query
     */
    #[Scope]
    protected function visibleToMcp(Builder $query): void
    {
        if (McpViewer::canManage()) {
            return;
        }

        $query->published();
    }

    /** @return Attribute<string, never> */
    protected function version(): Attribute
    {
        return Attribute::get($this->formatVersion(...));
    }

    public function isPublished(): bool
    {
        return $this->published_at?->lte(now()) ?? false;
    }

    public function publish(): void
    {
        $this->update(['published_at' => now()]);
    }

    public function unpublish(): void
    {
        $this->update(['published_at' => null]);
    }

    public function bumpPatch(): void
    {
        $this->update(['version_patch' => $this->version_patch + 1]);
    }

    public function bumpMinor(): void
    {
        $this->update([
            'version_minor' => $this->version_minor + 1,
            'version_patch' => 0,
        ]);
    }

    public function bumpMajor(): void
    {
        $this->update([
            'version_major' => $this->version_major + 1,
            'version_minor' => 0,
            'version_patch' => 0,
        ]);
    }

    /**
     * Slide numbers count from 1 in display order, whatever the stored positions are.
     */
    public function slideNumber(int $number): ?Slide
    {
        if ($number < 1) {
            return null;
        }

        return $this->slides()->skip($number - 1)->first();
    }

    public function placeSlide(Slide $slide, int $number): void
    {
        $others = $this->slides()->whereKeyNot($slide->id)->get();

        $others->splice(max($number - 1, 0), 0, [$slide]);

        $this->numberSlides($others);
    }

    /** @param Collection<int, Slide>|null $slides */
    public function numberSlides(?Collection $slides = null): void
    {
        $slides ??= $this->slides()->get();

        foreach ($slides->values() as $index => $slide) {
            $slide->update(['position' => $index + 1]);
        }
    }

    public static function freeSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'deck';
        $slug = $base;
        $suffix = 1;

        while (Deck::where('slug', $slug)->exists()) {
            $suffix++;
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }

    private function formatVersion(): string
    {
        return "{$this->version_major}.{$this->version_minor}.{$this->version_patch}";
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }
}
