<?php

use App\Http\Controllers\CoursesController;
use App\Http\Controllers\DeckPresentersController;
use App\Http\Controllers\DecksController;
use App\Http\Controllers\ExportsController;
use App\Http\Controllers\SearchResultsController;
use App\Http\Controllers\TopicsController;
use App\Models\Deck;
use Illuminate\Support\Facades\Route;

Route::get('/', [DecksController::class, 'index'])
    ->name('home')
    ->can('viewAny', Deck::class);

Route::view('lessen-in-je-ai', 'ai.index')
    ->name('ai.index');

Route::get('zoeken', [SearchResultsController::class, 'index'])
    ->name('search.index');

Route::get('vakken/{course}', [CoursesController::class, 'show'])
    ->name('courses.show')
    ->can('view', 'course');

Route::get('onderwerpen/{topic}', [TopicsController::class, 'show'])
    ->name('topics.show')
    ->can('view', 'topic');

Route::get('decks/{deck}/{number?}', [DecksController::class, 'show'])
    ->name('decks.show')
    ->whereNumber('number')
    ->can('view', 'deck');

Route::get('decks/{deck}/presenter/{number?}', [DeckPresentersController::class, 'show'])
    ->name('decks.presenter')
    ->whereNumber('number')
    ->can('view', 'deck');

Route::get('exports/{file}', [ExportsController::class, 'show'])
    ->name('exports.show')
    ->where('file', '[A-Za-z0-9_-]+\.zip')
    ->can('manageSlides');
