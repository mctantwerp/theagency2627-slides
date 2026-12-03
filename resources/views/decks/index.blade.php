<x-layouts.catalog title="Slides">
    <x-catalog.heading title="Multimedia & Creatieve Technologie" :count="$courses->sum(fn ($course) => $course->decks->count())" />
    <x-catalog.course-groups :courses="$courses" />
</x-layouts.catalog>
