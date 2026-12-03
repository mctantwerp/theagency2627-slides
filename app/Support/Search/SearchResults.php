<?php

namespace App\Support\Search;

use App\Models\Deck;
use App\Models\Slide;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Collection;

class SearchResults
{
    /**
     * @param  Collection<int, Topic>  $topics
     * @param  Collection<int, Deck>  $decks
     * @param  Collection<int, Slide>  $slides
     */
    public function __construct(
        public readonly Collection $topics = new Collection,
        public readonly Collection $decks = new Collection,
        public readonly Collection $slides = new Collection,
    ) {}

    public function isEmpty(): bool
    {
        if ($this->topics->isNotEmpty()) {
            return false;
        }

        return $this->decks->isEmpty() && $this->slides->isEmpty();
    }
}
