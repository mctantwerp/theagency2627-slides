<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use Illuminate\Contracts\View\View;

class DeckPresentersController
{
    public function show(Deck $deck, string $number = '1'): View
    {
        $deck->load(['course', 'slides.layout']);

        abort_if((int) $number < 1 || (int) $number > max($deck->slides->count(), 1), 404);

        return view('decks.presenter', [
            'deck' => $deck,
            'number' => (int) $number,
        ]);
    }
}
