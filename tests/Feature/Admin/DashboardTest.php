<?php

use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\DecksNeedingAttention;
use App\Filament\Widgets\DeckStats;
use App\Filament\Widgets\RecentDecks;
use App\Models\Deck;
use App\Models\Slide;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    config()->set('admin.email', 'admin@example.com');
    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));
});

it('shows the dashboard with its quick actions', function () {
    $this->get(Dashboard::getUrl())->assertOk();

    livewire(Dashboard::class)
        ->assertActionExists('createDeck')
        ->assertActionExists('importPdf')
        ->assertActionExists('viewSite');
});

it('counts published decks, drafts and slides', function () {
    $published = Deck::factory()->published()->create();
    Deck::factory()->count(2)->create();
    Slide::factory()->count(4)->for($published)->create();

    livewire(DeckStats::class)
        ->assertSeeInOrder(['Gepubliceerd', '1', 'Concepten', '2', 'Slides', '4']);
});

it('lists the most recently changed decks', function () {
    $old = Deck::factory()->create(['updated_at' => now()->subYear()]);
    $recent = Deck::factory()->count(5)->create();

    livewire(RecentDecks::class)
        ->assertCanSeeTableRecords($recent)
        ->assertCanNotSeeTableRecords([$old]);
});

it('lists drafts and empty decks as needing attention', function () {
    $draft = Deck::factory()->create();
    Slide::factory()->for($draft)->create();
    $empty = Deck::factory()->published()->create();
    $finished = Deck::factory()->published()->create();
    Slide::factory()->for($finished)->create();

    livewire(DecksNeedingAttention::class)
        ->assertCanSeeTableRecords([$draft, $empty])
        ->assertCanNotSeeTableRecords([$finished]);
});
