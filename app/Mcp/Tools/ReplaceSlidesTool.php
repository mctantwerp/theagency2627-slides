<?php

namespace App\Mcp\Tools;

use App\Mcp\Concerns\OnlyForAdmin;
use App\Mcp\Concerns\WorksWithDecks;
use App\Support\Slides\SlideAttributes;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;

#[Name('replace-slides')]
#[Description('Vervang alle slides van een deck in één keer. Gebruik dit om een nieuw deck te vullen. Als één slide fout is, verandert er niets.')]
#[IsDestructive]
class ReplaceSlidesTool extends Tool
{
    use OnlyForAdmin;
    use WorksWithDecks;

    public function handle(Request $request, SlideAttributes $attributes): Response
    {
        $deck = $this->deck($request);

        $request->validate([
            'slides' => ['required', 'array', 'min:1', 'max:150'],
            'slides.*' => ['required', 'array'],
        ]);

        $slides = [];
        $errors = [];

        foreach (array_values($request->get('slides')) as $index => $slide) {
            $number = $index + 1;

            try {
                $slides[] = [...$attributes->validate($deck, $slide), 'position' => $number];
            } catch (ValidationException $exception) {
                foreach (Arr::flatten($exception->errors()) as $message) {
                    $errors[] = "Slide {$number}: {$message}";
                }
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['slides' => $errors]);
        }

        $deck->getConnection()->transaction(function () use ($deck, $slides): void {
            $deck->slides()->delete();
            $deck->slides()->createMany($slides);
        });

        return Response::json($this->summary($deck));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'deck' => $schema->string()->description('Slug van het deck.')->required(),
            'slides' => $schema->array()->items($schema->object([
                'layout' => $schema->string()->required(),
                'title' => $schema->string()->required(),
                'body' => $schema->string(),
                'notes' => $schema->string(),
            ]))->required(),
        ];
    }
}
