<x-layouts.app :title="'Presenteren: '.$deck->title">
    <x-player.frame :deck="$deck" :number="$number" :url="route('decks.presenter', $deck)" :presenter="true">
        <aside class="presenter-panel" aria-label="Presentator">
            <div class="presenter-times">
                <div>
                    <p class="presenter-label">Verstreken</p>
                    <p class="presenter-time" data-elapsed>00:00</p>
                </div>
                <div>
                    <p class="presenter-label">Klok</p>
                    <p class="presenter-time" data-time>--:--</p>
                </div>
                <button type="button" class="player-button" data-reset>Herstart timer</button>
            </div>

            <p class="presenter-label">Volgende</p>
            <div class="presenter-next" data-next></div>

            <p class="presenter-label">Notities</p>
            <div class="presenter-notes">
                @can('viewNotes', $deck)
                    @foreach($deck->slides as $slide)
                        <div data-note="{{ $loop->iteration }}" @if($loop->iteration !== $number) hidden @endif>{{ $slide->notes ?: 'Geen notities.' }}</div>
                    @endforeach
                @else
                    <p>Notities zijn alleen zichtbaar voor de lesgever.</p>
                    <a href="{{ route('filament.admin.auth.login') }}" class="underline">Inloggen</a>
                @endcan
            </div>
        </aside>
    </x-player.frame>
</x-layouts.app>
