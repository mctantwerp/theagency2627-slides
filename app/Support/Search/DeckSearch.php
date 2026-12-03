<?php

namespace App\Support\Search;

use App\Models\Deck;
use App\Models\Slide;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class DeckSearch
{
    /**
     * Searches published content only, so the same results are safe for everyone.
     */
    public function search(string $term): SearchResults
    {
        if (mb_strlen(trim($term)) < 2) {
            return new SearchResults;
        }

        $words = $this->words($term);

        $published = function (Builder $decks): void {
            /** @var Builder<Deck> $decks */
            $decks->published();
        };

        return new SearchResults(
            topics: Topic::matching($words)->whereHas('decks', $published)->orderBy('name')->limit(5)->get(),
            decks: Deck::published()->matching($words)->with('course')->orderBy('title')->limit(10)->get(),
            slides: Slide::select('slides.*')
                ->withNumber()
                ->matching($words)
                ->whereHas('deck', $published)
                ->with('deck.course')
                ->orderBy('deck_id')
                ->orderBy('position')
                ->limit(30)
                ->get(),
        );
    }

    /** @return list<string> */
    public function words(string $term): array
    {
        return Str::of($term)->squish()->explode(' ')->filter()->take(6)->values()->all();
    }
}
