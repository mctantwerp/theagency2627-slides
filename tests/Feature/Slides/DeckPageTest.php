<?php

use App\Models\Deck;
use App\Models\Slide;
use App\Models\User;
use App\Support\Slides\SlideBodyValidator;
use Database\Seeders\BrandingSeeder;
use Database\Seeders\CourseSeeder;
use Database\Seeders\ExampleDeckSeeder;
use Database\Seeders\LayoutSeeder;

beforeEach(function () {
    $this->seed([LayoutSeeder::class, BrandingSeeder::class, CourseSeeder::class, ExampleDeckSeeder::class]);
    $this->deck = Deck::sole();
});

it('seeds only slides that pass validation', function () {
    $errors = Slide::with('layout')->get()
        ->flatMap(fn (Slide $slide) => app(SlideBodyValidator::class)->validate($slide->layout->key, $slide->body));

    expect($errors->all())->toBe([]);
});

it('shows every layout of a published deck with the fixed elements', function () {
    $response = $this->get(route('decks.show', $this->deck))->assertOk();

    foreach (['title', 'agenda', 'statement', 'columns', 'callout', 'section', 'cards', 'media', 'code', 'closing'] as $layout) {
        $response->assertSee("slide layout-{$layout}", false);
    }

    $response->assertSee('Multimedia &amp; Creatieve Technologie · 0.0 General', false)
        ->assertSee('Voorbeeld van alle layouts · v1.0.0')
        ->assertSee('10 / 10');
});

it('ends every title with exactly one accent dot', function () {
    $this->deck->slides()->where('position', 2)->update(['title' => 'Agenda.']);

    $this->get(route('decks.show', $this->deck))
        ->assertSee('Agenda<span class="slide-dot">.</span>', false);
});

it('numbers section slides in order', function () {
    $this->get(route('decks.show', $this->deck))
        ->assertSee('<p class="slide-section-number">01</p>', false);
});

it('hides an unpublished deck from visitors', function () {
    $this->deck->update(['published_at' => null]);

    $this->get(route('decks.show', $this->deck))->assertNotFound();
});

it('shows an unpublished deck to the admin', function () {
    $this->deck->update(['published_at' => null]);
    config()->set('admin.email', 'admin@example.com');

    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']))
        ->get(route('decks.show', $this->deck))
        ->assertOk();
});
