<?php

namespace App\View\Components;

use App\Models\Course;
use App\Models\Deck;
use App\Models\Topic;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\Component;

class CatalogSidebar extends Component
{
    public function render(): View
    {
        $publishedOnly = function (Builder $decks): void {
            /** @var Builder<Deck> $decks */
            $decks->published();
        };

        return view('components.catalog-sidebar', [
            'courses' => Course::withCount(['decks' => $publishedOnly])->with(['branding.colors', 'branding.media'])->orderBy('position')->get(),
            'topics' => Topic::whereHas('decks', $publishedOnly)->withCount(['decks' => $publishedOnly])->orderBy('name')->get(),
        ]);
    }
}
