<?php

use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;

function playerDeck(int $slides = 3, bool $published = true): Deck
{
    $factory = $published ? Deck::factory()->published() : Deck::factory();
    $deck = $factory->create();
    $layout = Layout::firstOrCreate(['key' => 'statement'], ['name' => 'Statement']);

    foreach (range(1, $slides) as $position) {
        Slide::factory()->for($deck)->for($layout)->create([
            'position' => $position * 10,
            'title' => "Slide nummer {$position}",
            'notes' => 'Geheime notitie',
        ]);
    }

    return $deck;
}

it('starts at the first slide', function () {
    $this->get(route('decks.show', playerDeck()))
        ->assertOk()
        ->assertViewHas('number', 1)
        ->assertSee('data-total="3"', false);
});

it('gives every slide its own url, counted by order and not by position', function () {
    $deck = playerDeck();

    $response = $this->get(route('decks.show', [$deck, 2]))->assertOk()->assertViewHas('number', 2);

    expect($response->getContent())->toMatch('/class="player-slide is-active"\s+data-slide="2"/')
        ->and(substr_count($response->getContent(), 'is-active'))->toBe(1);
});

it('gives a 404 for a slide that does not exist', function (string $number) {
    $this->get(route('decks.show', playerDeck()).'/'.$number)->assertNotFound();
})->with(['0', '4', 'abc', '99999999999999999999']);

it('hides an unpublished deck on a slide url too', function () {
    $this->get(route('decks.show', [playerDeck(published: false), 2]))->assertNotFound();
});

it('never sends speaker notes to visitors', function () {
    $this->get(route('decks.show', playerDeck()))->assertDontSee('Geheime notitie');
});

it('copes with a deck without slides', function () {
    $deck = Deck::factory()->published()->create();

    $this->get(route('decks.show', $deck))->assertOk()->assertSee('Dit deck heeft nog geen slides.');
});

it('offers drawing tools and a canvas', function () {
    $this->get(route('decks.show', playerDeck()))
        ->assertSee('data-drawing-layer', false)
        ->assertSee('data-tool="laser"', false)
        ->assertSee('data-drawing-action="export"', false);
});

it('has nothing to draw on without slides', function () {
    $this->get(route('decks.show', Deck::factory()->published()->create()))
        ->assertDontSee('data-drawing-layer', false)
        ->assertDontSee('data-drawing-toolbar', false);
});
