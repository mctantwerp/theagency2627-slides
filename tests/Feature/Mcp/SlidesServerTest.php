<?php

use App\Mcp\Servers\LocalSlidesServer;
use App\Mcp\Tools\AddSlideTool;
use App\Mcp\Tools\BumpVersionTool;
use App\Mcp\Tools\CreateDeckTool;
use App\Mcp\Tools\DeleteSlideTool;
use App\Mcp\Tools\GetDeckTool;
use App\Mcp\Tools\ListCoursesTool;
use App\Mcp\Tools\ListDecksTool;
use App\Mcp\Tools\ListLayoutsTool;
use App\Mcp\Tools\ListTopicsTool;
use App\Mcp\Tools\MoveSlideTool;
use App\Mcp\Tools\PublishDeckTool;
use App\Mcp\Tools\ReplaceSlidesTool;
use App\Mcp\Tools\UnpublishDeckTool;
use App\Mcp\Tools\UpdateDeckTool;
use App\Mcp\Tools\UpdateSlideTool;
use App\Mcp\Tools\UploadMediaTool;
use App\Models\Course;
use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;
use App\Models\Topic;
use App\Support\Slides\LayoutGuide;
use App\Support\Slides\SlideBodyValidator;
use Database\Seeders\LayoutSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(LayoutSeeder::class);
});

function deckWithSlides(string ...$titles): Deck
{
    $deck = Deck::factory()->create(['slug' => 'demo']);

    foreach ($titles as $index => $title) {
        Slide::factory()->for($deck)->create([
            'position' => $index + 1,
            'title' => $title,
            'layout_id' => Layout::where('key', 'statement')->sole()->id,
        ]);
    }

    return $deck;
}

function slideTitles(Deck $deck): array
{
    return $deck->slides()->pluck('title')->all();
}

it('describes every layout with an example that passes validation', function () {
    $guide = app(LayoutGuide::class)->all();

    expect(array_keys($guide))->toEqualCanonicalizing(Layout::pluck('key')->all());

    foreach ($guide as $key => $layout) {
        $example = str_replace('media:schema.png', 'https://example.com/schema.png', (string) $layout['example']);

        expect(app(SlideBodyValidator::class)->validate($key, $example))->toBe([]);
    }

    LocalSlidesServer::tool(ListLayoutsTool::class)->assertOk()->assertSee('::: column');
});

it('lists courses, topics and decks', function () {
    $deck = deckWithSlides('Een');
    $deck->topics()->attach(Topic::factory()->create(['slug' => 'git']));
    Deck::factory()->create(['slug' => 'ander']);

    LocalSlidesServer::tool(ListCoursesTool::class)->assertSee($deck->course->slug);
    LocalSlidesServer::tool(ListTopicsTool::class)->assertSee('git');
    LocalSlidesServer::tool(ListDecksTool::class, ['topic' => 'git'])->assertSee('demo')->assertDontSee('ander');
});

it('creates a deck with new and existing topics', function () {
    $course = Course::factory()->create(['slug' => 'web']);
    Topic::factory()->create(['name' => 'Git', 'slug' => 'git']);

    LocalSlidesServer::tool(CreateDeckTool::class, [
        'title' => 'Git voor starters',
        'course' => 'web',
        'topics' => ['git', 'Terminal'],
    ])->assertOk()->assertSee('git-voor-starters');

    $deck = Deck::sole();

    expect($deck->course->is($course))->toBeTrue()
        ->and($deck->topics()->pluck('slug')->sort()->values()->all())->toBe(['git', 'terminal'])
        ->and(Topic::count())->toBe(2)
        ->and($deck->isPublished())->toBeFalse();
});

it('gives a second deck with the same title its own slug', function () {
    Course::factory()->create(['slug' => 'web']);

    LocalSlidesServer::tool(CreateDeckTool::class, ['title' => 'Git', 'course' => 'web']);
    LocalSlidesServer::tool(CreateDeckTool::class, ['title' => 'Git', 'course' => 'web'])->assertSee('git-2');
});

it('updates only what is given', function () {
    $deck = deckWithSlides();
    $deck->update(['label' => 'MCT']);
    $deck->topics()->attach(Topic::factory()->create());

    LocalSlidesServer::tool(UpdateDeckTool::class, ['deck' => 'demo', 'title' => 'Nieuw'])->assertOk();

    expect($deck->fresh()->title)->toBe('Nieuw')
        ->and($deck->fresh()->label)->toBe('MCT')
        ->and($deck->topics()->count())->toBe(1);
});

it('adds a slide at the end or at a given number', function () {
    $deck = deckWithSlides('Een', 'Twee');

    LocalSlidesServer::tool(AddSlideTool::class, ['deck' => 'demo', 'layout' => 'statement', 'title' => 'Drie'])->assertOk();
    LocalSlidesServer::tool(AddSlideTool::class, ['deck' => 'demo', 'layout' => 'statement', 'title' => 'Nul', 'number' => 1])->assertOk();

    expect(slideTitles($deck))->toBe(['Nul', 'Een', 'Twee', 'Drie'])
        ->and($deck->slides()->pluck('position')->all())->toBe([1, 2, 3, 4]);
});

it('explains why a slide is refused', function () {
    $deck = deckWithSlides();

    LocalSlidesServer::tool(AddSlideTool::class, ['deck' => 'demo', 'layout' => 'columns', 'title' => 'x', 'body' => 'nee'])
        ->assertHasErrors(['De layout "columns" heeft 2 of 3 "column"-blokken nodig, gevonden: 0.']);

    expect($deck->slides()->count())->toBe(0);
});

it('updates a slide and validates the result as a whole', function () {
    $deck = deckWithSlides('Een');

    LocalSlidesServer::tool(UpdateSlideTool::class, ['deck' => 'demo', 'number' => 1, 'notes' => 'Rustig aan'])->assertOk();
    LocalSlidesServer::tool(UpdateSlideTool::class, ['deck' => 'demo', 'number' => 1, 'layout' => 'code'])
        ->assertHasErrors(['De layout "code" heeft een codeblok nodig.']);

    $slide = $deck->slides()->sole();

    expect($slide->notes)->toBe('Rustig aan')
        ->and($slide->title)->toBe('Een')
        ->and($slide->layout->key)->toBe('statement');
});

it('moves and deletes slides', function () {
    $deck = deckWithSlides('Een', 'Twee', 'Drie');

    LocalSlidesServer::tool(MoveSlideTool::class, ['deck' => 'demo', 'number' => 3, 'to' => 1])->assertOk();
    expect(slideTitles($deck))->toBe(['Drie', 'Een', 'Twee']);

    LocalSlidesServer::tool(DeleteSlideTool::class, ['deck' => 'demo', 'number' => 2])->assertOk();
    expect(slideTitles($deck))->toBe(['Drie', 'Twee'])
        ->and($deck->slides()->pluck('position')->all())->toBe([1, 2]);

    LocalSlidesServer::tool(DeleteSlideTool::class, ['deck' => 'demo', 'number' => 9])
        ->assertHasErrors(['Slide 9 bestaat niet. Dit deck heeft 2 slides.']);
});

it('replaces a whole deck at once, or nothing', function () {
    $deck = deckWithSlides('Oud');

    LocalSlidesServer::tool(ReplaceSlidesTool::class, ['deck' => 'demo', 'slides' => [
        ['layout' => 'title', 'title' => 'A'],
        ['layout' => 'code', 'title' => 'B', 'body' => 'geen code'],
    ]])->assertHasErrors(['Slide 2: De layout "code" heeft een codeblok nodig.']);
    expect(slideTitles($deck))->toBe(['Oud']);

    LocalSlidesServer::tool(ReplaceSlidesTool::class, ['deck' => 'demo', 'slides' => [
        ['layout' => 'title', 'title' => 'A'],
        ['layout' => 'closing', 'title' => 'B', 'notes' => 'dag'],
    ]])->assertOk();
    expect(slideTitles($deck))->toBe(['A', 'B']);
});

it('shows notes and unpublished decks', function () {
    $deck = deckWithSlides('Een');
    $deck->slides()->update(['notes' => 'Geheim']);

    LocalSlidesServer::tool(GetDeckTool::class, ['deck' => 'demo'])->assertSee(['Geheim', '"published":false']);
});

it('bumps the version, publishes and unpublishes', function () {
    $deck = deckWithSlides('Een');

    LocalSlidesServer::tool(BumpVersionTool::class, ['deck' => 'demo', 'part' => 'minor'])->assertSee('1.1.0');
    LocalSlidesServer::tool(PublishDeckTool::class, ['deck' => 'demo'])->assertOk();
    expect($deck->fresh()->isPublished())->toBeTrue();

    LocalSlidesServer::tool(UnpublishDeckTool::class, ['deck' => 'demo'])->assertOk();
    expect($deck->fresh()->isPublished())->toBeFalse();
});

it('refuses to publish an empty or broken deck', function () {
    $deck = deckWithSlides();

    LocalSlidesServer::tool(PublishDeckTool::class, ['deck' => 'demo'])->assertHasErrors(['Een deck zonder slides kan niet gepubliceerd worden.']);

    Slide::factory()->for($deck)->create(['layout_id' => Layout::where('key', 'code')->sole()->id, 'body' => null]);

    LocalSlidesServer::tool(PublishDeckTool::class, ['deck' => 'demo'])->assertHasErrors(['Slide 1: De layout "code" heeft een codeblok nodig.']);
    expect($deck->fresh()->isPublished())->toBeFalse();
});

it('uploads an image from base64', function () {
    Storage::fake('public');
    $deck = deckWithSlides();
    $data = base64_encode(UploadedFile::fake()->image('x.png', 100, 50)->getContent());

    LocalSlidesServer::tool(UploadMediaTool::class, ['deck' => 'demo', 'filename' => 'Mijn Schema.png', 'alt' => 'Schema', 'data' => $data])
        ->assertOk()
        ->assertSee('media:mijn-schema.png');

    expect($deck->images()->count())->toBe(1);
});

it('uploads an image from a public url', function () {
    Storage::fake('public');
    $deck = deckWithSlides();
    Http::fake(['*' => Http::response(UploadedFile::fake()->image('x.jpg', 80, 80)->getContent())]);

    LocalSlidesServer::tool(UploadMediaTool::class, ['deck' => 'demo', 'filename' => 'foto', 'alt' => 'Foto', 'url' => 'https://93.184.216.34/foto'])
        ->assertOk()
        ->assertSee('media:foto.jpg');
});

it('never fetches from unsafe addresses', function (string $url) {
    Http::fake();
    deckWithSlides();

    LocalSlidesServer::tool(UploadMediaTool::class, ['deck' => 'demo', 'filename' => 'x', 'alt' => 'x', 'url' => $url])->assertHasErrors();

    Http::assertNothingSent();
})->with([
    'http://93.184.216.34/a.png',
    'https://127.0.0.1/a.png',
    'https://localhost/a.png',
    'https://10.0.0.5/a.png',
    'https://169.254.169.254/latest/meta-data',
    'https://93.184.216.34:8443/a.png',
    'file:///etc/passwd',
]);

it('refuses data that is not a supported image', function (string $data) {
    deckWithSlides();

    LocalSlidesServer::tool(UploadMediaTool::class, ['deck' => 'demo', 'filename' => 'x.png', 'alt' => 'x', 'data' => $data])->assertHasErrors();
})->with([base64_encode('<svg></svg>'), '***geen base64***']);
