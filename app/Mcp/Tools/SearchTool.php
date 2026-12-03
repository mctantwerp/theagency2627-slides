<?php

namespace App\Mcp\Tools;

use App\Models\Deck;
use App\Models\Slide;
use App\Models\Topic;
use App\Support\Search\DeckSearch;
use App\Support\Search\Snippet;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('search')]
#[Description('Zoek in de gepubliceerde lessen: onderwerpen, decks en slides.')]
#[IsReadOnly]
class SearchTool extends Tool
{
    public function handle(Request $request, DeckSearch $search, Snippet $snippets): Response
    {
        $data = $request->validate(['query' => ['required', 'string', 'min:2', 'max:100']]);
        $results = $search->search($data['query']);

        return Response::json([
            'topics' => $results->topics->map(fn (Topic $topic): array => [
                'topic' => $topic->slug,
                'name' => $topic->name,
                'url' => route('topics.show', $topic),
            ])->all(),
            'decks' => $results->decks->map(fn (Deck $deck): array => [
                'deck' => $deck->slug,
                'title' => $deck->title,
                'course' => $deck->course->slug,
                'url' => route('decks.show', $deck),
            ])->all(),
            'slides' => $results->slides->map(fn (Slide $slide): array => [
                'deck' => $slide->deck->slug,
                'number' => $slide->number,
                'title' => $slide->title,
                'snippet' => $snippets->make($slide->body, $data['query']),
                'url' => route('decks.show', [$slide->deck, $slide->number]),
            ])->all(),
        ]);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()->description('Zoekwoorden. Elk woord moet voorkomen.')->required(),
        ];
    }
}
