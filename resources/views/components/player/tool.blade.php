@props(['label', 'tool' => null, 'action' => null, 'pressed' => false])
<button
    type="button"
    class="player-button"
    aria-label="{{ $label }}"
    title="{{ $label }}"
    @if($tool) data-tool="{{ $tool }}" aria-pressed="{{ $pressed ? 'true' : 'false' }}" @endif
    @if($action) data-drawing-action="{{ $action }}" @endif
>
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{{ $slot }}</svg>
</button>
