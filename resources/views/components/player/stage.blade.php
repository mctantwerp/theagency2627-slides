@props(['deck', 'number'])
<div class="player-main">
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
</div>
