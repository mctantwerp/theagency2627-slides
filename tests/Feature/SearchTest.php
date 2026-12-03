<?php

use App\Models\Deck;
use App\Models\Slide;
use App\Models\Topic;
use App\Support\Search\DeckSearch;
use App\Support\Search\Snippet;

function searchableDeck(string $title, array $slides = [], bool $published = true): Deck
{
    $factory = $published ? Deck::factory()->published() : Deck::factory();
    $deck = $factory->create(['title' => $title, 'intro' => null, 'label' => null]);

    foreach ($slides as $index => $attributes) {
        Slide::factory()->for($deck)->create([
            'position' => ($index + 1) * 10,
            'title' => 'Leeg',
            'body' => null,
            ...$attributes,
        ]);
    }

    return $deck;
}

function search(string $term)
{
    return app(DeckSearch::class)->search($term);
}

it('finds decks by title, intro and topic', function () {
    searchableDeck('Werken met Git');
    searchableDeck('Intro')->update(['intro' => 'Alles over git.']);
    searchableDeck('Samenwerken')->topics()->attach(Topic::factory()->create(['name' => 'git', 'slug' => 'git']));
    searchableDeck('Typografie');

    expect(search('git')->decks->pluck('title')->all())->toBe(['Intro', 'Samenwerken', 'Werken met Git'])
        ->and(search('git')->topics->pluck('slug')->all())->toBe(['git']);
});

it('links a slide match to its number in the player', function () {
    $deck = searchableDeck('Deck', [
        ['title' => 'Een'],
        ['title' => 'Twee', 'body' => 'Hier staat rebase uitgelegd.'],
    ]);

    $slide = search('rebase')->slides->sole();

    expect($slide->number)->toBe(2);

    $this->get(route('search.index', ['q' => 'rebase']))
        ->assertOk()
        ->assertSee(route('decks.show', [$deck, 2]))
        ->assertSee('Hier staat rebase uitgelegd.');
});

it('needs every word to match', function () {
    searchableDeck('Git branches');
    searchableDeck('Git commits');

    expect(search('git branches')->decks->pluck('title')->all())->toBe(['Git branches']);
});

it('never searches unpublished decks or speaker notes', function () {
    $draft = searchableDeck('Geheim ontwerp', [['title' => 'Geheim']], published: false);
    $draft->topics()->attach(Topic::factory()->create(['name' => 'geheimtopic']));
    searchableDeck('Openbaar', [['notes' => 'geheim wachtwoord']]);

    $results = search('geheim');

    expect($results->decks)->toBeEmpty()
        ->and($results->slides)->toBeEmpty()
        ->and($results->topics)->toBeEmpty();
});

it('treats wildcard characters as plain text', function (string $term) {
    searchableDeck('Gewone titel');
    searchableDeck('Korting 100% of_niet!');

    expect(search($term)->decks->pluck('title')->all())->toBe(['Korting 100% of_niet!']);
})->with(['0%', 'f_n', 't!']);

it('waits for at least two characters', function (string $term) {
    searchableDeck('Aap');

    expect(search($term)->isEmpty())->toBeTrue();
})->with(['', ' ', 'a', ' a ']);

it('shows a readable snippet instead of markdown syntax', function () {
    $snippet = app(Snippet::class)->make("::: column Voordelen\n- **Snel** en [simpel](https://example.com)\n:::\n\n```php\necho 1;\n```", 'snel');

    expect($snippet)->toBe('Voordelen Snel en simpel echo 1;');
});

it('cuts a long snippet around the match', function () {
    $snippet = app(Snippet::class)->make(str_repeat('voor ', 60).'naald '.str_repeat('na ', 60), 'naald');

    expect($snippet)->toContain('naald')->toStartWith('…')->toEndWith('…')
        ->and(mb_strlen($snippet))->toBeLessThan(180);
});

it('returns only the results for the search dialog', function () {
    searchableDeck('Git');

    $this->get(route('search.index', ['q' => 'git']), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertSee('Git')
        ->assertDontSee('<html', false);
});

it('says when nothing is found', function () {
    $this->get(route('search.index', ['q' => 'niets']))->assertSee('Niets gevonden.');
});

it('puts a search field in the sidebar', function () {
    $this->get(route('home'))->assertSee(route('search.index'))->assertSee('data-search-dialog', false);
});

it('refuses an absurdly long search', function () {
    $this->get(route('search.index', ['q' => str_repeat('a', 101)]))->assertRedirect();
});
