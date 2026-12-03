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

#[Name('bump-version')]
#[Description('Verhoog de versie: patch (kleine fix), minor (nieuwe inhoud) of major (grote herwerking).')]
class BumpVersionTool extends Tool
{
    use OnlyForAdmin;
    use WorksWithDecks;

    public function handle(Request $request): Response
    {
        $deck = $this->deck($request);
        $data = $request->validate(['part' => ['required', 'in:patch,minor,major']]);

        $bumps = [
            'patch' => $deck->bumpPatch(...),
            'minor' => $deck->bumpMinor(...),
            'major' => $deck->bumpMajor(...),
        ];

        $bumps[$data['part']]();

        return Response::json($this->summary($deck));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'deck' => $schema->string()->description('Slug van het deck.')->required(),
            'part' => $schema->string()->enum(['patch', 'minor', 'major'])->required(),
        ];
    }
}
