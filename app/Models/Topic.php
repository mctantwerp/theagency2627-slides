<?php

namespace App\Models;

use App\Models\Concerns\Searchable;
use Database\Factories\TopicFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'slug', 'description'])]
class Topic extends Model
{
    /** @use HasFactory<TopicFactory> */
    use HasFactory;

    use Searchable;

    /**
     * @param  Builder<Topic>  $query
     * @param  list<string>  $words
     */
    #[Scope]
    protected function matching(Builder $query, array $words): void
    {
        foreach ($words as $word) {
            $query->where(function (Builder $either) use ($word): void {
                /** @var Builder<Topic> $either */
                $this->orWhereContains($either, ['name'], $word);
            });
        }
    }

    /** @return BelongsToMany<Deck, $this> */
    public function decks(): BelongsToMany
    {
        return $this->belongsToMany(Deck::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
