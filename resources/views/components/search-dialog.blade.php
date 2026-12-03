<dialog class="search-dialog" data-search-dialog aria-label="Zoeken">
    <form action="{{ route('search.index') }}" class="flex gap-2">
        <label for="search-dialog-input" class="sr-only">Zoekterm</label>
        <input id="search-dialog-input" type="search" name="q" maxlength="100" autocomplete="off" class="search-input" placeholder="Zoeken in alle lessen" data-search-input>
        <button type="button" class="search-button" data-search-close>Sluit</button>
    </form>
    <div class="search-output" data-search-output aria-live="polite">
        <p class="search-empty">Typ minstens twee tekens.</p>
    </div>
</dialog>
