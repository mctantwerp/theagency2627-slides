<?php

use App\Models\Course;
use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;
use App\Models\Topic;

function catalogDeck(array $attributes = [], bool $published = true): Deck
{
    $factory = Deck::factory();

    if ($published) {
        $factory = $factory->published();
    }

    $deck = $factory->create($attributes);

    Slide::factory()->for($deck)->for(Layout::firstOrCreate(['key' => 'title'], ['name' => 'Titel']))
        ->create(['title' => "Cover van {$deck->title}"]);

    return $deck;
}

it('groups published decks per course in course order', function () {
    $second = Course::factory()->create(['name' => 'Tweede vak', 'position' => 2]);
    $first = Course::factory()->create(['name' => 'Eerste vak', 'position' => 1]);
    catalogDeck(['title' => 'Deck B', 'course_id' => $second->id]);
    catalogDeck(['title' => 'Deck A', 'course_id' => $first->id]);

    $this->get(route('home'))
        ->assertOk()
        ->assertViewHas('courses', fn ($courses) => $courses->pluck('name')->all() === ['Eerste vak', 'Tweede vak']);
});

it('never shows anything of an unpublished deck', function () {
    $topic = Topic::factory()->create(['name' => 'geheimonderwerp']);
    $deck = catalogDeck(['title' => 'Geheim deck'], published: false);
    $deck->topics()->attach($topic);

    foreach ([route('home'), route('courses.show', $deck->course), route('topics.show', $topic)] as $url) {
        $this->get($url)->assertOk()->assertDontSee('Geheim deck');
    }

    $this->get(route('home'))->assertDontSee('geheimonderwerp');
});

it('shows the details of a deck on its card', function () {
    $topic = Topic::factory()->create(['name' => 'markdown']);
    $deck = catalogDeck(['title' => 'Markdown basis', 'label' => 'Zelfstudie', 'version_patch' => 2]);
    $deck->topics()->attach($topic);

    $this->get(route('home'))
        ->assertSee('Markdown basis')
        ->assertSee('Zelfstudie · 1 slide · v1.0.2 · '.$deck->fresh()->updated_at->format('Y-m-d'))
        ->assertSee('#markdown')
        ->assertSee('Cover van Markdown basis')
        ->assertSee(route('decks.show', $deck));
});

it('counts only published decks in the sidebar', function () {
    $course = Course::factory()->create();
    catalogDeck(['course_id' => $course->id]);
    catalogDeck(['course_id' => $course->id], published: false);

    $this->get(route('home'))->assertSee('<span class="catalog-count">1</span>', false);
});

it('shows only the decks of the chosen course', function () {
    $deck = catalogDeck(['title' => 'Van hier']);
    $other = catalogDeck(['title' => 'Van elders']);

    $this->get(route('courses.show', $deck->course))
        ->assertOk()
        ->assertSee('Cover van Van hier')
        ->assertDontSee('Cover van Van elders');
});

it('shows the decks of a topic grouped per course', function () {
    $topic = Topic::factory()->create(['description' => 'Alles over git.']);
    $tagged = catalogDeck(['title' => 'Met git']);
    $tagged->topics()->attach($topic);
    $untagged = catalogDeck(['title' => 'Zonder', 'course_id' => $tagged->course_id]);
    catalogDeck(['title' => 'Elders']);

    $this->get(route('topics.show', $topic))
        ->assertOk()
        ->assertSee('Alles over git.')
        ->assertSee('Cover van Met git')
        ->assertDontSee('Cover van Zonder')
        ->assertViewHas('courses', fn ($courses) => $courses->count() === 1);
});

it('says so when there is nothing to show', function () {
    $this->get(route('courses.show', Course::factory()->create()))->assertSee('Nog geen lessen.');
});

it('gives a 404 for an unknown course or topic', function () {
    $this->get('vakken/bestaat-niet')->assertNotFound();
    $this->get('onderwerpen/bestaat-niet')->assertNotFound();
});

it('does not run extra queries per deck', function () {
    catalogDeck();
    $count = function (): int {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get(route('home'))->assertOk();

        return count(DB::getQueryLog());
    };
    $one = $count->call($this);

    catalogDeck();
    catalogDeck();

    expect($count->call($this))->toBe($one);
});
