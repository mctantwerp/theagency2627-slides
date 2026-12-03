<?php

namespace App\Mcp\Tools;

use App\Models\Course;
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
        return Response::json(Course::withCount('decks')->orderBy('position')->get()->map(fn (Course $course): array => [
            'course' => $course->slug,
            'code' => $course->code,
            'name' => $course->name,
            'decks' => $course->decks_count,
        ])->all());
    }
}
