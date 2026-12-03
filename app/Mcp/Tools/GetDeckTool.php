<?php

namespace App\Mcp\Tools;

use App\Mcp\Concerns\WorksWithDecks;
use App\Mcp\McpViewer;
use App\Models\Slide;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Name('get-deck')]
#[Description('Een les met alle slides in Markdown en de afbeeldingen. Alleen de beheerder krijgt ook de notities.')]
#[IsReadOnly]
class GetDeckTool extends Tool
{
    use WorksWithDecks;

    public function handle(Request $request): Response
    {
        $deck = $this->deck($request);
        $canManage = McpViewer::canManage();

        return Response::json([
            ...$this->summary($deck),
            'slides' => $deck->slides()->with('layout')->get()->values()->map(fn (Slide $slide, int $index): array => [
                'number' => $index + 1,
                'layout' => $slide->layout->key,
                'title' => $slide->title,
                'body' => $slide->body,
                'url' => route('decks.show', [$deck, $index + 1]),
                ...($canManage ? ['notes' => $slide->notes] : []),
            ])->all(),
            'images' => $deck->images()->get()->map(fn (Media $image): array => [
                'name' => $image->name,
                'alt' => $image->getCustomProperty('alt'),
                'markdown' => "![{$image->getCustomProperty('alt')}](media:{$image->name})",
                'url' => $image->getUrl('web'),
            ])->all(),
        ]);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'deck' => $schema->string()->description('Slug van het deck.')->required(),
        ];
    }
}
