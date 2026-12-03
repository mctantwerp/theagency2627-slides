<?php

namespace App\Mcp\Tools;

use App\Mcp\Concerns\OnlyForAdmin;
use App\Mcp\Concerns\WorksWithDecks;
use App\Models\Course;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Arr;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('update-deck')]
#[Description('Wijzig titel, intro, label, vak of onderwerpen. Alleen wat je meegeeft verandert.')]
class UpdateDeckTool extends Tool
{
    use OnlyForAdmin;
    use WorksWithDecks;

    public function handle(Request $request): Response
    {
        $deck = $this->deck($request);

        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'course' => ['sometimes', 'required', 'string', 'exists:courses,slug'],
            'topics' => ['sometimes', 'array'],
            'topics.*' => ['required', 'string', 'max:100'],
            'label' => ['sometimes', 'nullable', 'string', 'max:255'],
            'intro' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ], [
            'course.exists' => 'Dit vak bestaat niet. Gebruik list-courses.',
        ]);

        $deck->fill(Arr::only($data, ['title', 'label', 'intro']));

        if (isset($data['course'])) {
            $deck->course_id = Course::where('slug', $data['course'])->sole()->id;
        }

        $deck->save();

        if (isset($data['topics'])) {
            $this->syncTopics($deck, $data['topics']);
        }

        return Response::json($this->summary($deck));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'deck' => $schema->string()->description('Slug van het deck.')->required(),
            'title' => $schema->string(),
            'course' => $schema->string()->description('Slug van een vak.'),
            'topics' => $schema->array()->items($schema->string())->description('Vervangt alle onderwerpen.'),
            'label' => $schema->string(),
            'intro' => $schema->string(),
        ];
    }
}
