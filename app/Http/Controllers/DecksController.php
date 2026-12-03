<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Deck;
use Illuminate\Contracts\View\View;

class DecksController
{
    public function index(): View
    {
        return view('decks.index', [
            'courses' => Course::withCatalogDecks()->get(),
        ]);
    }

    public function show(Deck $deck, string $number = '1'): View
    {
        $deck->load(['course', 'slides.layout']);

        // A deck without slides still has a page of its own.
        abort_if((int) $number < 1 || (int) $number > max($deck->slides->count(), 1), 404);

        return view('decks.show', [
            'deck' => $deck,
            'number' => (int) $number,
        ]);
    }
}
