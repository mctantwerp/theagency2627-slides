<?php

namespace App\Models;

use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Relation;

#[Fillable(['code', 'name', 'slug', 'color', 'position'])]
class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    /** @return HasMany<Deck, $this> */
    public function decks(): HasMany
    {
        return $this->hasMany(Deck::class);
    }

    /**
     * Courses that have decks to show, optionally limited to one topic.
     *
     * @param  Builder<Course>  $query
     */
    #[Scope]
    protected function withCatalogDecks(Builder $query, ?Topic $topic = null): void
    {
        $query
            ->whereHas('decks', function (Builder $decks) use ($topic): void {
                /** @var Builder<Deck> $decks */
                $decks->published()->when($topic, fn (Builder $tagged) => $tagged->taggedWith($topic));
            })
            ->with(['decks' => function (Relation $decks) use ($topic): void {
                /** @var HasMany<Deck, Course> $decks */
                $decks->forCatalog();

                if ($topic) {
                    $decks->whereRelation('topics', 'topics.id', $topic->id);
                }
            }])
            ->orderBy('position');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
