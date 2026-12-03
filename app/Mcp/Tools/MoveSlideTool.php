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

#[Name('move-slide')]
#[Description('Verplaats een slide naar een ander nummer.')]
class MoveSlideTool extends Tool
{
    use OnlyForAdmin;
    use WorksWithDecks;

    public function handle(Request $request): Response
    {
        $deck = $this->deck($request);

        $data = $request->validate([
            'number' => ['required', 'integer'],
            'to' => ['required', 'integer', 'min:1'],
        ]);

        $deck->placeSlide($this->slide($deck, (int) $data['number']), (int) $data['to']);

        return Response::json($this->summary($deck));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'deck' => $schema->string()->description('Slug van het deck.')->required(),
            'number' => $schema->integer()->description('Slidenummer, te beginnen bij 1.')->required(),
            'to' => $schema->integer()->description('Nieuw slidenummer.')->required(),
        ];
    }
}
