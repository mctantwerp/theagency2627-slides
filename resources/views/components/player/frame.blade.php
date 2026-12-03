@props(['deck', 'number', 'url', 'presenter' => false])
<main
    {{ $attributes->class(['player', 'is-presenter' => $presenter]) }}
    data-player
    data-url="{{ $url }}"
    data-slug="{{ $deck->slug }}"
    data-number="{{ $number }}"
    data-total="{{ $deck->slides->count() }}"
    style="--accent: var(--color-kdg-{{ $deck->course->color }})"
    @can('present', $deck)
        data-sync
        data-presenter-url="{{ route('decks.presenter', $deck) }}"
    @endcan
    @if($presenter) data-presenter @endif
>
    <h1 class="sr-only">{{ $deck->title }}</h1>

    <div class="player-body">
        <x-player.stage :deck="$deck" :number="$number" />
        {{ $slot }}
    </div>

    <nav class="player-toolbar" aria-label="Speler">
        <a href="{{ route('courses.show', $deck->course) }}" class="player-button">&larr; {{ $deck->course->name }}</a>

        @if($deck->slides->isNotEmpty())
            <div class="player-controls">
                <button type="button" class="player-button" data-action="previous" aria-label="Vorige slide">&lsaquo;</button>
                <span class="player-counter" data-counter aria-live="polite">{{ $number }} / {{ $deck->slides->count() }}</span>
                <button type="button" class="player-button" data-action="next" aria-label="Volgende slide">&rsaquo;</button>
                <button type="button" class="player-button" data-action="draw" aria-pressed="false" aria-keyshortcuts="d">Tekenen</button>
                <button type="button" class="player-button" data-action="overview" aria-keyshortcuts="g">Overzicht</button>
                @unless($presenter)
                    @can('present', $deck)
                        <button type="button" class="player-button" data-action="present" aria-keyshortcuts="s">Speaker mode</button>
                    @endcan
                @endunless
                <button type="button" class="player-button" data-action="fullscreen" aria-keyshortcuts="f">Volledig scherm</button>
            </div>
        @endif
    </nav>

    <div class="player-progress" aria-hidden="true">
        <div data-progress style="width: {{ $number / max($deck->slides->count(), 1) * 100 }}%"></div>
    </div>

    <div class="player-overview" data-overview hidden>
        <div class="player-grid" data-overview-grid></div>
    </div>
</main>
