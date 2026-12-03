<div class="drawing-toolbar" role="toolbar" aria-label="Tekenen" data-drawing-toolbar hidden>
    <x-player.tool label="Pen" tool="pen" :pressed="true"><path d="M4 20l4-1L19 8l-3-3L5 16z" /></x-player.tool>
    <x-player.tool label="Lijn" tool="line"><path d="M5 19L19 5" /></x-player.tool>
    <x-player.tool label="Pijl" tool="arrow"><path d="M5 19L19 5M9 5h10v10" /></x-player.tool>
    <x-player.tool label="Rechthoek" tool="rect"><rect x="4" y="6" width="16" height="12" rx="1" /></x-player.tool>
    <x-player.tool label="Cirkel" tool="ellipse"><circle cx="12" cy="12" r="8" /></x-player.tool>
    <x-player.tool label="Tekst" tool="text"><path d="M5 6h14M12 6v13M9 19h6" /></x-player.tool>
    <x-player.tool label="Laserpointer" tool="laser"><circle cx="12" cy="12" r="2.5" /><circle cx="12" cy="12" r="8" /></x-player.tool>
    <x-player.tool label="Verplaatsen" tool="move"><path d="M12 3v18M3 12h18M9 6l3-3 3 3M9 18l3 3 3-3M6 9l-3 3 3 3M18 9l3 3-3 3" /></x-player.tool>
    <x-player.tool label="Gum" tool="eraser"><path d="M8 19h12M5 14l8-8 6 6-7 7H9z" /></x-player.tool>

    <span class="drawing-divider" aria-hidden="true"></span>

    @foreach(['var(--accent)' => 'Vakkleur', '#000000' => 'Zwart', '#ff645a' => 'Rood', '#37be87' => 'Groen', '#6991c8' => 'Blauw', '#ffffff' => 'Wit'] as $value => $label)
        <button type="button" class="drawing-color" data-color style="background: {{ $value }}" aria-label="{{ $label }}" title="{{ $label }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>
    @endforeach

    <span class="drawing-divider" aria-hidden="true"></span>

    <x-player.tool label="Ongedaan maken" action="undo"><path d="M9 14L4 9l5-5M4 9h10a6 6 0 010 12h-3" /></x-player.tool>
    <x-player.tool label="Alles op deze slide wissen" action="clear"><path d="M4 7h16M10 7V4h4v3M6 7l1 13h10l1-13" /></x-player.tool>
    <x-player.tool label="Opslaan als PNG" action="export"><path d="M12 3v12M7 10l5 5 5-5M4 20h16" /></x-player.tool>
    <x-player.tool label="Tekenen sluiten" action="close"><path d="M6 6l12 12M18 6L6 18" /></x-player.tool>
</div>
