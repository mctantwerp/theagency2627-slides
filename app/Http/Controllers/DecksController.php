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

    public function show(Deck $deck): View
    {
        return view('decks.show', [
            'deck' => $deck->load(['course', 'slides.layout']),
        ]);
    }
}
