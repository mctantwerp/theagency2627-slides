<?php

use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;
use App\Models\Topic;
use App\Models\User;

beforeEach(function () {
    config()->set('admin.email', 'admin@example.com');
    $layout = Layout::firstOrCreate(['key' => 'statement'], ['name' => 'Statement']);

    $this->deck = Deck::factory()->published()->create(['slug' => 'open', 'title' => 'Open les']);
    Slide::factory()->for($this->deck)->for($layout)->create(['title' => 'Rebase', 'body' => 'Uitleg.', 'notes' => 'Geheime notitie']);

    $this->draft = Deck::factory()->create(['slug' => 'concept', 'title' => 'Geheim rebase concept']);
    Slide::factory()->for($this->draft)->for($layout)->create(['title' => 'Geheime rebase']);
    $this->draft->topics()->attach(Topic::factory()->create(['slug' => 'geheimtopic', 'name' => 'geheimtopic']));
});

function mcp(string $method, array $params = [], array $headers = [])
{
    return test()->postJson('mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => $method, 'params' => (object) $params], $headers);
}

function mcpCall(string $tool, array $arguments = [])
{
    return mcp('tools/call', ['name' => $tool, 'arguments' => (object) $arguments]);
}

function toolNames($response): array
{
    return collect($response->json('result.tools'))->pluck('name')->sort()->values()->all();
}

it('offers anyone only the reading tools', function () {
    expect(toolNames(mcp('tools/list')->assertOk()))
        ->toBe(['get-deck', 'list-courses', 'list-decks', 'list-topics', 'search']);
});

it('cannot be written to without a token', function (string $tool) {
    $response = mcpCall($tool, ['deck' => 'open', 'title' => 'Gehackt', 'course' => $this->deck->course->slug, 'number' => 1]);

    expect($response->json('error'))->not->toBeNull()
        ->and($this->deck->fresh()->title)->toBe('Open les')
        ->and($this->deck->fresh()->isPublished())->toBeTrue()
        ->and($this->deck->slides()->count())->toBe(1)
        ->and(Deck::count())->toBe(2);
})->with(['create-deck', 'update-deck', 'delete-slide', 'unpublish-deck']);

it('returns a published deck with slides but without notes', function () {
    $content = mcpCall('get-deck', ['deck' => 'open'])->assertOk()->json('result.content.0.text');

    expect($content)->toContain('Rebase', 'Uitleg.')
        ->not->toContain('Geheime notitie', '"notes"');
});

it('never reveals anything unpublished', function (string $tool, array $arguments) {
    $response = mcpCall($tool, $arguments)->assertOk();

    expect($response->getContent())->not->toContain('Geheim rebase', 'Geheime rebase', 'geheimtopic');
})->with([
    ['list-decks', []],
    ['list-topics', []],
    ['get-deck', ['deck' => 'concept']],
    ['search', ['query' => 'rebase']],
]);

it('counts only published decks', function () {
    $courses = json_decode(mcpCall('list-courses')->json('result.content.0.text'), true);

    expect(collect($courses)->firstWhere('course', $this->draft->course->slug)['decks'])->toBe(0);
});

it('answers the same for a draft and a deck that does not exist', function () {
    $draft = mcpCall('get-deck', ['deck' => 'concept'])->json('result');
    $missing = mcpCall('get-deck', ['deck' => 'bestaat-niet'])->json('result');

    expect($draft)->toBe($missing);
});

it('searches slides and links to them', function () {
    $content = mcpCall('search', ['query' => 'rebase'])->json('result.content.0.text');
    $results = json_decode($content, true);

    expect($results['slides'])->toHaveCount(1)
        ->and($results['slides'][0]['url'])->toBe(route('decks.show', [$this->deck, 1]));
});

it('shows the admin everything', function () {
    $token = User::factory()->create(['email' => 'admin@example.com'])->createToken('x')->plainTextToken;
    $headers = ['Authorization' => "Bearer {$token}"];

    expect(toolNames(mcp('tools/list', [], $headers)))->toHaveCount(17);

    expect(mcp('tools/call', ['name' => 'get-deck', 'arguments' => ['deck' => 'concept']], $headers)->json('result.content.0.text'))
        ->toContain('Geheime rebase', '"notes"');
});

it('limits how fast anonymous visitors can ask', function () {
    foreach (range(1, 120) as $attempt) {
        mcp('tools/list')->assertOk();
    }

    mcp('tools/list')->assertTooManyRequests();
});

it('explains on a public page how to add the server', function () {
    $this->get(route('ai.index'))
        ->assertOk()
        ->assertSee(route('mcp.slides'))
        ->assertSee(['Claude', 'ChatGPT']);

    $this->get(route('home'))->assertSee(route('ai.index'));
});
