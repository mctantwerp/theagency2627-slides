<?php

namespace App\Models;

use Database\Factories\DeckFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/** @property Carbon|null $published_at */
#[Fillable(['course_id', 'title', 'slug', 'label', 'intro', 'version_major', 'version_minor', 'version_patch', 'published_at'])]
class Deck extends Model
{
    /** @use HasFactory<DeckFactory> */
    use HasFactory;

    /** @var array<string, int> */
    protected $attributes = [
        'version_major' => 1,
        'version_minor' => 0,
        'version_patch' => 0,
    ];

    protected static function booted(): void
    {
        // The database cascade skips model events, which remove the image files.
        static::deleting(function (Deck $deck): void {
            $deck->images->each->delete();
        });
    }

    /** @return HasMany<Image, $this> */
    public function images(): HasMany
    {
        return $this->hasMany(Image::class);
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
     * Everything a deck card needs.
     *
     * @param  Builder<Deck>  $query
     */
    #[Scope]
    protected function forCatalog(Builder $query): void
    {
        $query->published()
            ->with(['course', 'topics', 'coverSlide.layout'])
            ->withCount('slides')
            ->orderBy('title');
    }

    /** @param Builder<Deck> $query */
    #[Scope]
    protected function taggedWith(Builder $query, Topic $topic): void
    {
        $query->whereRelation('topics', 'topics.id', $topic->id);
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
