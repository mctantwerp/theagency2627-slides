@props(['courses'])
@forelse($courses as $course)
    <section class="mt-10">
        <h2 class="flex items-center gap-3 text-2xl font-medium">
            <span class="catalog-dot size-4" style="background: var(--color-kdg-{{ $course->color }})"></span>
            <span class="font-mono text-lg text-neutral-400">{{ $course->code }}</span>
            <a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a>
            <span class="font-mono text-sm text-neutral-400">{{ $course->decks->count() }}</span>
        </h2>
        <div class="deck-grid">
            @foreach($course->decks as $deck)
                <x-catalog.deck-card :deck="$deck" />
            @endforeach
        </div>
    </section>
@empty
    <p class="mt-10 text-neutral-500">Nog geen lessen.</p>
@endforelse
