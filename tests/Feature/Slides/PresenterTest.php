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

it('gives visitors speaker mode without any notes', function () {
    $this->get(route('decks.presenter', $this->deck))
        ->assertOk()
        ->assertSee('data-next', false)
        ->assertSee('Notities zijn alleen zichtbaar voor de lesgever.')
        ->assertDontSee(['Notitie 1', 'Notitie 2']);
});

it('hides the notes from other users too', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('decks.presenter', $this->deck))
        ->assertDontSee('Notitie 1');
});

it('hides an unpublished deck from visitors here as well', function () {
    $this->deck->update(['published_at' => null]);

    $this->get(route('decks.presenter', $this->deck))->assertNotFound();
});

it('shows the admin the notes, timer and next slide', function () {
    $this->actingAs($this->admin)
        ->get(route('decks.presenter', [$this->deck, 2]))
        ->assertOk()
        ->assertViewHas('number', 2)
        ->assertSee(['Notitie 1', 'Notitie 2'])
        ->assertSee('data-next', false)
        ->assertSee('data-elapsed', false);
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
        ->assertSee('data-action="present"', false);
});

it('offers speaker mode to everyone from the bar at the top', function () {
    $this->get(route('decks.show', $this->deck))
        ->assertSeeInOrder(['class="player-bar"', 'data-action="present"', 'data-stage'], false)
        ->assertSee(route('decks.presenter', $this->deck));
});

it('shows title, course and version in the bar', function () {
    $this->get(route('decks.show', $this->deck))
        ->assertSee($this->deck->title)
        ->assertSee("{$this->deck->course->code} {$this->deck->course->name} · v1.0.0");
});

it('explains the keyboard shortcuts', function () {
    $this->get(route('decks.show', $this->deck))
        ->assertSee('data-action="help"', false)
        ->assertSee('data-help', false);
});
