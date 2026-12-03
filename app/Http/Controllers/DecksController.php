<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use Illuminate\Contracts\View\View;

class DecksController
{
    public function show(Deck $deck): View
    {
        return view('decks.show', [
            'deck' => $deck->load(['course', 'slides.layout']),
        ]);
    }
}
