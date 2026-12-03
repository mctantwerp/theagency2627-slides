<?php

namespace App\Models;

use App\Models\Concerns\Searchable;
use Database\Factories\SlideFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** @property-read int|null $number Only set by the withNumber scope. */
#[Fillable(['deck_id', 'layout_id', 'position', 'title', 'body', 'notes'])]
class Slide extends Model
{
    /** @use HasFactory<SlideFactory> */
    use HasFactory;

    use Searchable;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'number' => 'integer',
        ];
    }

    /** @var list<string> */
    protected $touches = ['deck'];

    /**
     * Notes are left out on purpose: they are private.
     *
     * @param  Builder<Slide>  $query
     * @param  list<string>  $words
     */
    #[Scope]
    protected function matching(Builder $query, array $words): void
    {
        foreach ($words as $word) {
            $query->where(function (Builder $either) use ($word): void {
                /** @var Builder<Slide> $either */
                $this->orWhereContains($either, ['title', 'body'], $word);
            });
        }
    }

    /**
     * Adds the number the player uses: the place of the slide within its deck.
     *
     * @param  Builder<Slide>  $query
     */
    #[Scope]
    protected function withNumber(Builder $query): void
    {
        $query->addSelect(['number' => Slide::from('slides as earlier')
            ->selectRaw('count(*)')
            ->whereColumn('earlier.deck_id', 'slides.deck_id')
            ->whereColumn('earlier.position', '<=', 'slides.position'),
        ]);
    }

    /** @return BelongsTo<Deck, $this> */
    public function deck(): BelongsTo
    {
        return $this->belongsTo(Deck::class);
    }

    /** @return BelongsTo<Layout, $this> */
    public function layout(): BelongsTo
    {
        return $this->belongsTo(Layout::class);
    }
}
