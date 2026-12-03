@props(['deck'])
<article class="deck-card">
    <div class="deck-thumbnail" inert>
        @if($deck->coverSlide)
            <x-slide :deck="$deck" :slide="$deck->coverSlide" :number="1" :total="$deck->slides_count" />
        @else
            <div class="aspect-video bg-white"></div>
        @endif
    </div>

    <div class="deck-details">
        <h3 class="text-lg font-medium">
            <a href="{{ route('decks.show', $deck) }}" class="deck-link">{{ $deck->title }}</a>
        </h3>
        <p class="text-sm text-neutral-500">
            {{ collect([$deck->label, $deck->slides_count.' '.($deck->slides_count === 1 ? 'slide' : 'slides'), "v{$deck->version}", $deck->updated_at->format('Y-m-d')])->filter()->join(' · ') }}
        </p>
        @if($deck->topics->isNotEmpty())
            <ul class="deck-topics">
                @foreach($deck->topics as $topic)
                    <li><a href="{{ route('topics.show', $topic) }}">#{{ $topic->name }}</a></li>
                @endforeach
            </ul>
        @endif
    </div>
</article>
