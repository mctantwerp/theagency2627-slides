<?php

namespace App\Mcp\Tools;

use App\Mcp\Concerns\OnlyForAdmin;
use App\Mcp\Concerns\WorksWithDecks;
use App\Support\Slides\SlideAttributes;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('add-slide')]
#[Description('Voeg een slide toe, achteraan of op een bepaald nummer.')]
class AddSlideTool extends Tool
{
    use OnlyForAdmin;
    use WorksWithDecks;

    public function handle(Request $request, SlideAttributes $attributes): Response
    {
        $deck = $this->deck($request);
        $request->validate(['number' => ['nullable', 'integer', 'min:1']]);

        $slide = $deck->slides()->create([
            ...$attributes->validate($deck, $request->all()),
            'position' => $deck->slides()->max('position') + 1,
        ]);

        $deck->placeSlide($slide, (int) $request->get('number', $deck->slides()->count()));

        return Response::json($this->summary($deck));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'deck' => $schema->string()->description('Slug van het deck.')->required(),
            'layout' => $schema->string()->description('Sleutel uit list-layouts.'),
            'title' => $schema->string()->description('Titel, zonder punt op het einde.'),
            'body' => $schema->string()->description('Markdown volgens de layout.'),
            'notes' => $schema->string()->description('Notities voor de spreker.'),
            'number' => $schema->integer()->description('Gewenst slidenummer. Leeg is achteraan.'),
        ];
    }
}
