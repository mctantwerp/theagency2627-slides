<?php

namespace App\Mcp\Tools;

use App\Mcp\Concerns\OnlyForAdmin;
use App\Mcp\Concerns\WorksWithDecks;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;

#[Name('delete-slide')]
#[Description('Verwijder een slide.')]
#[IsDestructive]
class DeleteSlideTool extends Tool
{
    use OnlyForAdmin;
    use WorksWithDecks;

    public function handle(Request $request): Response
    {
        $deck = $this->deck($request);
        $request->validate(['number' => ['required', 'integer']]);

        $this->slide($deck, (int) $request->get('number'))->delete();
        $deck->numberSlides();

        return Response::json($this->summary($deck));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'deck' => $schema->string()->description('Slug van het deck.')->required(),
            'number' => $schema->integer()->description('Slidenummer, te beginnen bij 1.')->required(),
        ];
    }
}
