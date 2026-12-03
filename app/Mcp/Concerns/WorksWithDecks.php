<?php

namespace App\Mcp\Concerns;

use App\Models\Deck;
use App\Models\Slide;
use App\Models\Topic;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;

trait WorksWithDecks
{
    protected function deck(Request $request): Deck
    {
        $data = $request->validate([
            'deck' => ['required', 'string'],
        ]);

        // A hidden deck and a missing deck get the same answer.
        return Deck::visibleToMcp()->where('slug', $data['deck'])->first()
            ?? throw ValidationException::withMessages(['deck' => 'Dit deck bestaat niet. Gebruik list-decks.']);
    }

    protected function slide(Deck $deck, int $number): Slide
    {
        $slide = $deck->slideNumber($number);

        if (! $slide) {
            throw ValidationException::withMessages([
                'number' => "Slide {$number} bestaat niet. Dit deck heeft {$deck->slides()->count()} slides.",
            ]);
        }

        return $slide;
    }

    /** @param array<int, string> $names */
    protected function syncTopics(Deck $deck, array $names): void
    {
        $ids = collect($names)->map(fn (string $name): int => Topic::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name],
        )->id);

        $deck->topics()->sync($ids);
    }

    /** @return array<string, mixed> */
    protected function summary(Deck $deck): array
    {
        $deck = $deck->refresh()->load(['course', 'topics'])->loadCount('slides');

        return [
            'deck' => $deck->slug,
            'title' => $deck->title,
            'course' => $deck->course->slug,
            'topics' => $deck->topics->pluck('slug')->all(),
            'label' => $deck->label,
            'intro' => $deck->intro,
            'version' => $deck->version,
            'published' => $deck->isPublished(),
            'slide_count' => $deck->slides_count,
            'url' => route('decks.show', $deck),
        ];
    }
}
