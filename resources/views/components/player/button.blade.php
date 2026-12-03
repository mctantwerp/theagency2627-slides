@props(['action', 'label', 'key' => null])
<button
    type="button"
    {{ $attributes->class('player-button') }}
    data-action="{{ $action }}"
    aria-label="{{ $label }}"
    title="{{ $label }}{{ $key ? " ({$key})" : '' }}"
    @if($key) aria-keyshortcuts="{{ $key }}" @endif
>
    <x-player.icon>{{ $slot }}</x-player.icon>
</button>
