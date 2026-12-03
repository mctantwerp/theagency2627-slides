<x-layouts.app :title="$deck->title">
    <main
        class="player"
        data-player
        data-url="{{ route('decks.show', $deck) }}"
        data-slug="{{ $deck->slug }}"
        data-number="{{ $number }}"
        data-total="{{ $deck->slides->count() }}"
        style="--accent: var(--color-kdg-{{ $deck->course->color }})"
    >
        <h1 class="sr-only">{{ $deck->title }}</h1>

        <div class="player-stage" data-stage>
            @forelse($deck->slides as $slide)
                <div @class(['player-slide', 'is-active' => $loop->iteration === $number]) data-slide="{{ $loop->iteration }}">
                    <x-slide
                        :deck="$deck"
                        :slide="$slide"
                        :number="$loop->iteration"
                        :total="$loop->count"
                        :section-number="$deck->slides->take($loop->iteration)->where('layout.key', 'section')->count()"
                    />
                </div>
            @empty
                <p>Dit deck heeft nog geen slides.</p>
            @endforelse

            @if($deck->slides->isNotEmpty())
                <canvas class="drawing-layer" data-drawing-layer aria-hidden="true"></canvas>
            @endif
        </div>

        @if($deck->slides->isNotEmpty())
            <x-player.drawing-toolbar />
        @endif

        <nav class="player-toolbar" aria-label="Speler">
            <a href="{{ route('courses.show', $deck->course) }}" class="player-button">&larr; {{ $deck->course->name }}</a>

            @if($deck->slides->isNotEmpty())
                <div class="player-controls">
                    <button type="button" class="player-button" data-action="previous" aria-label="Vorige slide">&lsaquo;</button>
                    <span class="player-counter" data-counter aria-live="polite">{{ $number }} / {{ $deck->slides->count() }}</span>
                    <button type="button" class="player-button" data-action="next" aria-label="Volgende slide">&rsaquo;</button>
                    <button type="button" class="player-button" data-action="draw" aria-pressed="false" aria-keyshortcuts="d">Tekenen</button>
                    <button type="button" class="player-button" data-action="overview" aria-keyshortcuts="g">Overzicht</button>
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
</x-layouts.app>
