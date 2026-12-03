<?php

use App\Http\Controllers\DecksController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('decks/{deck}', [DecksController::class, 'show'])
    ->name('decks.show')
    ->can('view', 'deck');
