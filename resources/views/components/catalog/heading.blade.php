@props(['title', 'count', 'eyebrow' => 'Karel de Grote Hogeschool', 'intro' => null])
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="font-mono text-xs tracking-[0.35em] text-neutral-500 uppercase">{{ $eyebrow }}</p>
        <h1 class="mt-2 font-display text-4xl sm:text-5xl">
            {{ $title }} <span class="font-mono text-lg text-neutral-400">{{ $count }}</span>
        </h1>
        @if($intro)
            <p class="mt-3 max-w-2xl text-neutral-600 dark:text-neutral-400">{{ $intro }}</p>
        @endif
    </div>

    <div class="catalog-view-switcher" role="group" aria-label="Weergave">
        <button type="button" data-view-option="large" aria-pressed="true">Groot</button>
        <button type="button" data-view-option="small" aria-pressed="false">Klein</button>
        <button type="button" data-view-option="list" aria-pressed="false">Lijst</button>
    </div>
</div>
