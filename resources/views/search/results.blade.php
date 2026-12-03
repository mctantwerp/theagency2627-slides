@inject('snippets', 'App\Support\Search\Snippet')
@if(mb_strlen(trim($term)) < 2)
    <p class="search-empty">Typ minstens twee tekens.</p>
@elseif($results->isEmpty())
    <p class="search-empty">Niets gevonden.</p>
@else
    @if($results->topics->isNotEmpty())
        <h2 class="search-heading">Onderwerpen</h2>
        <ul>
            @foreach($results->topics as $topic)
                <li><a class="search-result" href="{{ route('topics.show', $topic) }}">#{{ $topic->name }}</a></li>
            @endforeach
        </ul>
    @endif

    @if($results->decks->isNotEmpty())
        <h2 class="search-heading">Decks</h2>
        <ul>
            @foreach($results->decks as $deck)
                <li>
                    <a class="search-result" href="{{ route('decks.show', $deck) }}">
                        <span class="search-title">{{ $deck->title }}</span>
                        <span class="search-meta">{{ $deck->course->code }} {{ $deck->course->name }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    @if($results->slides->isNotEmpty())
        <h2 class="search-heading">Slides</h2>
        <ul>
            @foreach($results->slides as $slide)
                <li>
                    <a class="search-result" href="{{ route('decks.show', [$slide->deck, $slide->number]) }}">
                        <span class="search-title">{{ $slide->title }}</span>
                        <span class="search-meta">{{ $slide->deck->title }} · slide {{ $slide->number }}</span>
                        <span class="search-snippet">{{ $snippets->make($slide->body, $term) }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
@endif
