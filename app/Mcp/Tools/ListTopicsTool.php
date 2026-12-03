<?php

namespace App\Mcp\Tools;

use App\Mcp\McpViewer;
use App\Models\Deck;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list-topics')]
#[Description('Lijst van alle onderwerpen.')]
#[IsReadOnly]
class ListTopicsTool extends Tool
{
    public function handle(): Response
    {
        $visible = function (Builder $decks): void {
            /** @var Builder<Deck> $decks */
            $decks->visibleToMcp();
        };

        return Response::json(Topic::withCount(['decks' => $visible])
            ->when(! McpViewer::canManage(), fn (Builder $query) => $query->whereHas('decks', $visible))
            ->orderBy('name')
            ->get()->map(fn (Topic $topic): array => [
                'topic' => $topic->slug,
                'name' => $topic->name,
                'description' => $topic->description,
                'decks' => $topic->decks_count,
            ])->all());
    }
}
