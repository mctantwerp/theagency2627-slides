<x-layouts.catalog title="Zoeken">
    <h1 class="font-display text-4xl">Zoeken</h1>

    <form action="{{ route('search.index') }}" class="mt-6 flex max-w-xl gap-2">
        <label for="search-page" class="sr-only">Zoekterm</label>
        <input id="search-page" type="search" name="q" value="{{ $term }}" maxlength="100" class="search-input" placeholder="Zoeken in alle lessen">
        <button type="submit" class="search-button">Zoek</button>
    </form>

    <div class="mt-6 max-w-3xl">
        @include('search.results')
    </div>
</x-layouts.catalog>
