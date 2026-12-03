<x-layouts.app :title="$deck->title">
    <x-player.frame :deck="$deck" :number="$number" :url="route('decks.show', $deck)" />
</x-layouts.app>
