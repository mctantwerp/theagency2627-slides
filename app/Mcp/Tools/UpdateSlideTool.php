<?php

namespace App\Mcp\Tools;

use App\Mcp\Concerns\OnlyForAdmin;
use App\Mcp\Concerns\WorksWithDecks;
use App\Support\Slides\SlideAttributes;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Arr;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('update-slide')]
#[Description('Wijzig een slide. Alleen wat je meegeeft verandert.')]
class UpdateSlideTool extends Tool
{
    use OnlyForAdmin;
    use WorksWithDecks;

    public function handle(Request $request, SlideAttributes $attributes): Response
    {
        $deck = $this->deck($request);
        $request->validate(['number' => ['required', 'integer']]);
        $slide = $this->slide($deck, (int) $request->get('number'));

        $slide->update($attributes->validate($deck, [
            'layout' => $slide->layout->key,
            'title' => $slide->title,
            'body' => $slide->body,
            'notes' => $slide->notes,
            ...Arr::only($request->all(), ['layout', 'title', 'body', 'notes']),
        ]));

        return Response::json($this->summary($deck));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'deck' => $schema->string()->description('Slug van het deck.')->required(),
            'number' => $schema->integer()->description('Slidenummer, te beginnen bij 1.')->required(),
            'layout' => $schema->string()->description('Sleutel uit list-layouts.'),
            'title' => $schema->string()->description('Titel, zonder punt op het einde.'),
            'body' => $schema->string()->description('Markdown volgens de layout.'),
            'notes' => $schema->string()->description('Notities voor de spreker.'),
        ];
    }
}
