<?php

namespace App\Mcp\Tools;

use App\Models\Course;
use App\Models\Deck;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list-courses')]
#[Description('Lijst van alle vakken.')]
#[IsReadOnly]
class ListCoursesTool extends Tool
{
    public function handle(): Response
    {
        $visible = function (Builder $decks): void {
            /** @var Builder<Deck> $decks */
            $decks->visibleToMcp();
        };

        return Response::json(Course::withCount(['decks' => $visible])->orderBy('position')->get()->map(fn (Course $course): array => [
            'course' => $course->slug,
            'code' => $course->code,
            'name' => $course->name,
            'decks' => $course->decks_count,
        ])->all());
    }
}
