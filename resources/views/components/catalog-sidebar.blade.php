<aside class="catalog-sidebar" id="catalog-sidebar">
    <div class="flex items-center justify-between">
        <a href="{{ route('home') }}" class="font-display text-4xl">Slides<span class="text-kdg-lime">.</span></a>
        <button type="button" class="catalog-icon-button" data-theme-toggle aria-label="Donkere modus">
            <span class="dark:hidden" aria-hidden="true">☾</span>
            <span class="hidden dark:inline" aria-hidden="true">☀</span>
        </button>
    </div>

    <form action="{{ route('search.index') }}" class="mt-6" role="search">
        <label for="search-sidebar" class="sr-only">Zoeken</label>
        <input id="search-sidebar" type="search" name="q" maxlength="100" class="search-input" placeholder="Zoeken  (⌘K)" aria-keyshortcuts="Meta+K Control+K">
    </form>

    <nav class="mt-8" aria-label="Vakken">
        <h2 class="catalog-nav-heading">Vakken</h2>
        <ul>
            @foreach($courses as $course)
                <li>
                    <a href="{{ route('courses.show', $course) }}" class="catalog-nav-link" @if(request()->url() === route('courses.show', $course)) aria-current="page" @endif>
                        <span class="catalog-dot" style="background: var(--color-kdg-{{ $course->color }})"></span>
                        <span class="catalog-code">{{ $course->code }}</span>
                        <span class="flex-1">{{ $course->name }}</span>
                        <span class="catalog-count">{{ $course->decks_count }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    @if($topics->isNotEmpty())
        <nav class="mt-8" aria-label="Onderwerpen">
            <h2 class="catalog-nav-heading">Onderwerpen</h2>
            <ul>
                @foreach($topics as $topic)
                    <li>
                        <a href="{{ route('topics.show', $topic) }}" class="catalog-nav-link" @if(request()->url() === route('topics.show', $topic)) aria-current="page" @endif>
                            <span class="catalog-code">#</span>
                            <span class="flex-1">{{ $topic->name }}</span>
                            <span class="catalog-count">{{ $topic->decks_count }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif

    <a href="{{ route('ai.index') }}" class="catalog-nav-link mt-8" @if(request()->routeIs('ai.index')) aria-current="page" @endif>Lessen in je AI</a>

    <div class="mt-auto pt-10">
        <img src="{{ asset('images/kdg/logo-black.png') }}" alt="Karel de Grote Hogeschool" class="w-32 opacity-60 dark:hidden">
        <img src="{{ asset('images/kdg/logo-white.png') }}" alt="Karel de Grote Hogeschool" class="hidden w-32 opacity-60 dark:block">
    </div>
</aside>
