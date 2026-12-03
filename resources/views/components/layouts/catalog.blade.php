@props(['title'])
<x-layouts.app :title="$title">
    <div class="catalog">
        <header class="catalog-topbar">
            <a href="{{ route('home') }}" class="font-display text-3xl">Slides<span class="text-kdg-lime">.</span></a>
            <button type="button" class="catalog-menu-button" data-menu-toggle aria-controls="catalog-sidebar" aria-expanded="false">Menu</button>
        </header>

        <x-catalog-sidebar />

        <main class="catalog-main" data-view="large">
            {{ $slot }}
        </main>

        <x-search-dialog />
    </div>
</x-layouts.app>
