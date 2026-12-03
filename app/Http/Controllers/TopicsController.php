<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Topic;
use Illuminate\Contracts\View\View;

class TopicsController
{
    public function show(Topic $topic): View
    {
        return view('topics.show', [
            'topic' => $topic,
            'courses' => Course::withCatalogDecks($topic)->get(),
        ]);
    }
}
