<?php

namespace App\Mcp\Tools;

use App\Models\Topic;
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
        return Response::json(Topic::withCount('decks')->orderBy('name')->get()->map(fn (Topic $topic): array => [
            'topic' => $topic->slug,
            'name' => $topic->name,
            'description' => $topic->description,
            'decks' => $topic->decks_count,
        ])->all());
    }
}
