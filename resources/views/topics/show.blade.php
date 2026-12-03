<x-layouts.catalog :title="$topic->name">
    <x-catalog.heading :title="'#'.$topic->name" :count="$courses->sum(fn ($course) => $course->decks->count())" eyebrow="Onderwerp" :intro="$topic->description" />
    <x-catalog.course-groups :courses="$courses" />
</x-layouts.catalog>
