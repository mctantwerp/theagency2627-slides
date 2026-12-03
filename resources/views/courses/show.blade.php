<x-layouts.catalog :title="$course->name">
    <x-catalog.heading :title="$course->name" :count="$decks->count()" :eyebrow="'Vak '.$course->code" />

    @if($decks->isEmpty())
        <p class="mt-10 text-neutral-500">Nog geen lessen.</p>
    @else
        <div class="deck-grid mt-10">
            @foreach($decks as $deck)
                <x-catalog.deck-card :deck="$deck" />
            @endforeach
        </div>
    @endif
</x-layouts.catalog>
