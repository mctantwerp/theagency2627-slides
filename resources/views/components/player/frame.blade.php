@props(['deck', 'number', 'url', 'presenter' => false])
<main
    {{ $attributes->class(['player', 'is-presenter' => $presenter]) }}
    data-player
    data-url="{{ $url }}"
    data-presenter-url="{{ route('decks.presenter', $deck) }}"
    data-slug="{{ $deck->slug }}"
    data-number="{{ $number }}"
    data-total="{{ $deck->slides->count() }}"
    style="--accent: var(--color-kdg-{{ $deck->course->color }})"
    @if($presenter) data-presenter @endif
>
    <x-player.bar :deck="$deck" :number="$number" :presenter="$presenter" />

    <div class="player-progress" aria-hidden="true">
        <div data-progress style="width: {{ $number / max($deck->slides->count(), 1) * 100 }}%"></div>
    </div>

    <div class="player-content">
        <div class="player-body">
            <x-player.stage :deck="$deck" :number="$number" />
            {{ $slot }}
        </div>

        <div class="player-overview" data-overview hidden>
            <div class="player-grid" data-overview-grid></div>
        </div>
    </div>

    <x-player.help />
</main>
