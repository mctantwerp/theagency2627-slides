<?php

namespace App\Mcp\Tools;

use App\Models\Deck;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list-decks')]
#[Description('Lijst van decks. Optioneel gefilterd op vak of onderwerp.')]
#[IsReadOnly]
class ListDecksTool extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'course' => ['nullable', 'string'],
            'topic' => ['nullable', 'string'],
        ]);

        $decks = Deck::visibleToMcp()
            ->with(['course', 'topics'])
            ->withCount('slides')
            ->when($data['course'] ?? null, fn (Builder $query, string $slug) => $query->whereRelation('course', 'slug', $slug))
            ->when($data['topic'] ?? null, fn (Builder $query, string $slug) => $query->whereRelation('topics', 'slug', $slug))
            ->orderBy('title')
            ->get();

        return Response::json($decks->map(fn (Deck $deck): array => [
            'deck' => $deck->slug,
            'title' => $deck->title,
            'course' => $deck->course->slug,
            'topics' => $deck->topics->pluck('slug')->all(),
            'version' => $deck->version,
            'published' => $deck->isPublished(),
            'slide_count' => $deck->slides_count,
        ])->all());
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'course' => $schema->string()->description('Slug van een vak.'),
            'topic' => $schema->string()->description('Slug van een onderwerp.'),
        ];
    }
}
