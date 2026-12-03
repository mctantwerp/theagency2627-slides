<?php

use App\Filament\Resources\Courses\Pages\ManageCourses;
use App\Filament\Resources\Decks\Pages\CreateDeck;
use App\Filament\Resources\Decks\Pages\EditDeck;
use App\Filament\Resources\Decks\Pages\ListDecks;
use App\Filament\Resources\Decks\RelationManagers\SlidesRelationManager;
use App\Filament\Resources\Topics\Pages\ManageTopics;
use App\Models\Course;
use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;
use App\Models\Topic;
use App\Models\User;
use App\Support\Slides\SlidePreview;
use Database\Seeders\LayoutSeeder;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;

use function Pest\Livewire\livewire;

beforeEach(function () {
    config()->set('admin.email', 'admin@example.com');
    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));
    $this->seed(LayoutSeeder::class);
});

function slidesManager(Deck $deck)
{
    return livewire(SlidesRelationManager::class, ['ownerRecord' => $deck, 'pageClass' => EditDeck::class]);
}

function layoutId(string $key): int
{
    return Layout::where('key', $key)->sole()->id;
}

it('opens every admin screen', function () {
    $deck = Deck::factory()->create();

    $this->get('/admin/decks')->assertOk();
    $this->get('/admin/decks/create')->assertOk();
    $this->get("/admin/decks/{$deck->slug}/edit")->assertOk();
    $this->get('/admin/courses')->assertOk();
    $this->get('/admin/topics')->assertOk();
});

it('creates a deck with a course and topics', function () {
    $course = Course::factory()->create();
    $topics = Topic::factory()->count(2)->create();

    livewire(CreateDeck::class)
        ->fillForm([
            'title' => 'Git voor starters',
            'slug' => 'git-voor-starters',
            'course_id' => $course->id,
            'topics' => $topics->pluck('id')->all(),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Deck::sole()->topics)->toHaveCount(2)
        ->and(Deck::sole()->version)->toBe('1.0.0');
});

it('refuses a slug that is already used', function () {
    $deck = Deck::factory()->create(['slug' => 'git']);

    livewire(CreateDeck::class)
        ->fillForm(['title' => 'Git', 'slug' => 'git', 'course_id' => $deck->course_id])
        ->call('create')
        ->assertHasFormErrors(['slug']);
});

it('lists decks', function () {
    $decks = Deck::factory()->count(2)->create();

    livewire(ListDecks::class)->assertCanSeeTableRecords($decks);
});

it('adds a new slide at the end', function () {
    $deck = Deck::factory()->create();
    Slide::factory()->for($deck)->create(['position' => 4]);

    slidesManager($deck)
        ->callAction(TestAction::make(CreateAction::class)->table(), [
            'layout_id' => layoutId('statement'),
            'title' => 'Nieuw',
            'body' => 'Tekst',
        ])
        ->assertHasNoFormErrors();

    expect($deck->slides()->where('title', 'Nieuw')->sole()->position)->toBe(5);
});

it('rejects a slide body that does not fit the layout', function (?string $body) {
    $deck = Deck::factory()->create();

    slidesManager($deck)
        ->callAction(TestAction::make(CreateAction::class)->table(), [
            'layout_id' => layoutId('columns'),
            'title' => 'Fout',
            'body' => $body,
        ])
        ->assertHasFormErrors(['body']);

    expect($deck->slides()->count())->toBe(0);
})->with([null, 'geen kolommen']);

it('validates the body again when a slide is edited', function () {
    $slide = Slide::factory()->create(['layout_id' => layoutId('statement')]);

    slidesManager($slide->deck)
        ->callAction(TestAction::make(EditAction::class)->table($slide), ['layout_id' => layoutId('code')])
        ->assertHasFormErrors(['body']);
});

it('bumps the version', function (string $action, string $version) {
    $deck = Deck::factory()->create(['version_major' => 1, 'version_minor' => 2, 'version_patch' => 3]);

    livewire(EditDeck::class, ['record' => $deck->slug])->callAction($action);

    expect($deck->fresh()->version)->toBe($version);
})->with([
    ['bumpPatch', '1.2.4'],
    ['bumpMinor', '1.3.0'],
    ['bumpMajor', '2.0.0'],
]);

it('publishes and unpublishes a deck', function () {
    $deck = Deck::factory()->create();

    livewire(EditDeck::class, ['record' => $deck->slug])->callAction('publish');
    expect($deck->fresh()->isPublished())->toBeTrue();

    livewire(EditDeck::class, ['record' => $deck->slug])->callAction('unpublish');
    expect($deck->fresh()->isPublished())->toBeFalse();
});

it('updates the deck date when a slide changes', function () {
    $deck = Deck::factory()->create(['updated_at' => now()->subWeek()]);

    Slide::factory()->for($deck)->create();

    expect($deck->fresh()->updated_at->isToday())->toBeTrue();
});

it('renders a preview of unsaved slide content', function () {
    $deck = Deck::factory()->create();

    $document = app(SlidePreview::class)->document($deck, layoutId('statement'), 'Nog niet bewaard', '**vet**', 1, 1);

    expect($document)->toContain('layout-statement', 'Nog niet bewaard', '<strong>vet</strong>')
        ->and(Slide::count())->toBe(0);
});

it('creates a course at the end of the list', function () {
    Course::factory()->create(['position' => 3]);

    livewire(ManageCourses::class)
        ->callAction(CreateAction::class, ['code' => '1.1', 'name' => 'Design', 'slug' => 'design', 'color' => 'red'])
        ->assertHasNoFormErrors();

    expect(Course::where('slug', 'design')->sole()->position)->toBe(4);
});

it('cannot delete a course that has decks', function () {
    $course = Deck::factory()->create()->course;

    livewire(ManageCourses::class)->assertActionHidden(TestAction::make(DeleteAction::class)->table($course));
});

it('creates a topic', function () {
    livewire(ManageTopics::class)
        ->callAction(CreateAction::class, ['name' => 'git', 'slug' => 'git'])
        ->assertHasNoFormErrors();

    expect(Topic::sole()->slug)->toBe('git');
});
