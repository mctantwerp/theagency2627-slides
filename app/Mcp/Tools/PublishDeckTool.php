<?php

namespace App\Mcp\Tools;

use App\Mcp\Concerns\OnlyForAdmin;
use App\Mcp\Concerns\WorksWithDecks;
use App\Models\Slide;
use App\Support\Slides\SlideBodyValidator;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('publish-deck')]
#[Description('Maak een deck zichtbaar voor studenten. Doe dit alleen als daar om gevraagd wordt.')]
class PublishDeckTool extends Tool
{
    use OnlyForAdmin;
    use WorksWithDecks;

    public function handle(Request $request, SlideBodyValidator $validator): Response
    {
        $deck = $this->deck($request);
        $slides = $deck->slides()->with('layout')->get()->values();

        if ($slides->isEmpty()) {
            return Response::error('Een deck zonder slides kan niet gepubliceerd worden.');
        }

        $errors = $slides->flatMap(fn (Slide $slide, int $index): array => array_map(
            fn (string $error): string => 'Slide '.($index + 1).": {$error}",
            $validator->validate($slide->layout->key, $slide->body, $deck),
        ));

        if ($errors->isNotEmpty()) {
            return Response::error($errors->implode("\n"));
        }

        $deck->publish();

        return Response::json($this->summary($deck));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'deck' => $schema->string()->description('Slug van het deck.')->required(),
        ];
    }
}
