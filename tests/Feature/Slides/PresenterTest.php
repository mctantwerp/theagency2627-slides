<?php

use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;
use App\Models\User;

beforeEach(function () {
    config()->set('admin.email', 'admin@example.com');
    $this->admin = User::factory()->create(['email' => 'admin@example.com']);
    $this->deck = Deck::factory()->published()->create();
    $layout = Layout::firstOrCreate(['key' => 'statement'], ['name' => 'Statement']);

    foreach ([1, 2] as $position) {
        Slide::factory()->for($this->deck)->for($layout)->create(['position' => $position, 'notes' => "Notitie {$position}"]);
    }
});

it('hides the presenter view from visitors and other users', function () {
    $this->get(route('decks.presenter', $this->deck))->assertNotFound();

    $this->actingAs(User::factory()->create())
        ->get(route('decks.presenter', $this->deck))
        ->assertNotFound();
});

it('shows the admin the notes, timer and next slide', function () {
    $this->actingAs($this->admin)
        ->get(route('decks.presenter', [$this->deck, 2]))
        ->assertOk()
        ->assertViewHas('number', 2)
        ->assertSee(['Notitie 1', 'Notitie 2'])
        ->assertSee('data-next', false)
        ->assertSee('data-elapsed', false)
        ->assertSee('data-sync', false);
});

it('also works for an unpublished deck', function () {
    $this->deck->update(['published_at' => null]);

    $this->actingAs($this->admin)->get(route('decks.presenter', $this->deck))->assertOk();
});

it('gives a 404 for a slide that does not exist', function () {
    $this->actingAs($this->admin)->get(route('decks.presenter', [$this->deck, 3]))->assertNotFound();
});

it('never puts notes in the window the audience sees', function () {
    $this->actingAs($this->admin)
        ->get(route('decks.show', $this->deck))
        ->assertDontSee('Notitie 1')
        ->assertSee('data-action="present"', false)
        ->assertSee('data-sync', false);
});

it('offers visitors no speaker mode and no syncing', function () {
    $this->get(route('decks.show', $this->deck))
        ->assertDontSee('data-action="present"', false)
        ->assertDontSee('data-sync', false);
});
