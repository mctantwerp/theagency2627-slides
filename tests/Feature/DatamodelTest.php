<?php

use App\Models\Course;
use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;
use App\Models\Topic;
use Database\Seeders\BrandingSeeder;
use Database\Seeders\CourseSeeder;
use Database\Seeders\ExampleDeckSeeder;
use Database\Seeders\LayoutSeeder;
use Illuminate\Database\QueryException;

it('gives a deck one course and several topics', function () {
    $deck = Deck::factory()
        ->has(Topic::factory()->count(2))
        ->create();

    expect($deck->course)->toBeInstanceOf(Course::class)
        ->and($deck->topics)->toHaveCount(2)
        ->and($deck->topics->first()->decks->first()->is($deck))->toBeTrue()
        ->and($deck->course->decks->first()->is($deck))->toBeTrue();
});

it('returns slides in position order', function () {
    $deck = Deck::factory()->create();

    Slide::factory()->for($deck)->create(['position' => 2, 'title' => 'Tweede']);
    Slide::factory()->for($deck)->create(['position' => 1, 'title' => 'Eerste']);

    expect($deck->slides->pluck('title')->all())->toBe(['Eerste', 'Tweede']);
});

it('only counts decks with a publication date in the past as published', function () {
    $published = Deck::factory()->published()->create();
    Deck::factory()->create();
    Deck::factory()->create(['published_at' => now()->addDay()]);

    expect(Deck::published()->pluck('id')->all())->toBe([$published->id]);
});

it('formats the version from three numbers', function () {
    $deck = Deck::factory()->create([
        'version_major' => 2,
        'version_minor' => 3,
        'version_patch' => 4,
    ]);

    expect($deck->version)->toBe('2.3.4');
});

it('starts a new deck at version 1.0.0', function () {
    $deck = Deck::create([
        'course_id' => Course::factory()->create()->id,
        'title' => 'Nieuw',
        'slug' => 'nieuw',
    ]);

    expect($deck->fresh()->version)->toBe('1.0.0');
});

it('finds courses, topics and decks by slug in urls', function () {
    expect((new Course)->getRouteKeyName())->toBe('slug')
        ->and((new Topic)->getRouteKeyName())->toBe('slug')
        ->and((new Deck)->getRouteKeyName())->toBe('slug');
});

it('refuses to delete a course that still has decks', function () {
    Deck::factory()->create()->course->delete();
})->throws(QueryException::class);

it('removes slides and topic links together with a deck', function () {
    $deck = Deck::factory()->has(Topic::factory())->has(Slide::factory())->create();

    $deck->delete();

    $this->assertDatabaseCount('slides', 0);
    $this->assertDatabaseCount('deck_topic', 0);
    $this->assertDatabaseCount('topics', 1);
});

it('seeds the layouts once', function () {
    $this->seed(LayoutSeeder::class);
    $this->seed(LayoutSeeder::class);

    expect(Layout::orderBy('id')->pluck('key')->all())->toBe([
        'title', 'agenda', 'statement', 'columns', 'callout',
        'section', 'cards', 'media', 'code', 'closing', 'page',
    ]);
});

it('seeds an example deck that uses every layout', function () {
    $this->seed([LayoutSeeder::class, BrandingSeeder::class, CourseSeeder::class, ExampleDeckSeeder::class]);
    $this->seed([LayoutSeeder::class, BrandingSeeder::class, CourseSeeder::class, ExampleDeckSeeder::class]);

    $deck = Deck::published()->sole();

    expect($deck->slides)->toHaveCount(10)
        ->and($deck->slides->pluck('layout_id')->unique())->toHaveCount(10)
        ->and(Course::count())->toBe(7);
});
