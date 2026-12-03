<?php

namespace App\Mcp\Tools;

use App\Mcp\Concerns\OnlyForAdmin;
use App\Mcp\Concerns\WorksWithDecks;
use App\Models\Course;
use App\Models\Deck;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Str;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('create-deck')]
#[Description('Maak een nieuw, ongepubliceerd deck zonder slides.')]
class CreateDeckTool extends Tool
{
    use OnlyForAdmin;
    use WorksWithDecks;

    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'course' => ['required', 'string', 'exists:courses,slug'],
            'topics' => ['nullable', 'array'],
            'topics.*' => ['required', 'string', 'max:100'],
            'label' => ['nullable', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:2000'],
        ], [
            'course.exists' => 'Dit vak bestaat niet. Gebruik list-courses.',
        ]);

        $deck = Deck::create([
            'course_id' => Course::where('slug', $data['course'])->sole()->id,
            'title' => $data['title'],
            'slug' => $this->freeSlug($data['title']),
            'label' => $data['label'] ?? null,
            'intro' => $data['intro'] ?? null,
        ]);

        $this->syncTopics($deck, $data['topics'] ?? []);

        return Response::json($this->summary($deck));
    }

    private function freeSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'deck';
        $slug = $base;
        $suffix = 1;

        while (Deck::where('slug', $slug)->exists()) {
            $suffix++;
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'title' => $schema->string()->required(),
            'course' => $schema->string()->description('Slug van een vak uit list-courses.')->required(),
            'topics' => $schema->array()->items($schema->string())->description('Onderwerpen. Nieuwe worden aangemaakt.'),
            'label' => $schema->string()->description('Klein label boven de titel, bv. MCT of Zelfstudie.'),
            'intro' => $schema->string()->description('Korte beschrijving.'),
        ];
    }
}
