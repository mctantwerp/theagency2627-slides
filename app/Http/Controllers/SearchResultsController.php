<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Support\Search\DeckSearch;
use Illuminate\Contracts\View\View;

class SearchResultsController
{
    public function index(SearchRequest $request, DeckSearch $search): View
    {
        $term = (string) $request->validated('q');

        // The search dialog only needs the list itself.
        return view($request->ajax() ? 'search.results' : 'search.index', [
            'term' => $term,
            'results' => $search->search($term),
        ]);
    }
}
