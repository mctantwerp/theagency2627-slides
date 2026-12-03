<x-layouts.app :title="$deck->title">
    <main class="mx-auto flex max-w-6xl flex-col gap-8 px-4 py-8">
        <a href="{{ route('courses.show', $deck->course) }}" class="text-sm text-neutral-500">&larr; {{ $deck->course->name }}</a>

        <h1 class="font-display text-3xl">{{ $deck->title }}<span class="text-kdg-violet">.</span></h1>

        @foreach($deck->slides as $slide)
            <x-slide
                :deck="$deck"
                :slide="$slide"
                :number="$loop->iteration"
                :total="$loop->count"
                :section-number="$deck->slides->take($loop->iteration)->where('layout.key', 'section')->count()"
            />
        @endforeach
    </main>
</x-layouts.app>
