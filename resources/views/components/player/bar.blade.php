@props(['deck', 'number', 'presenter' => false])
<header class="player-bar">
    <div class="player-heading">
        <a href="{{ route('courses.show', $deck->course) }}" class="player-button" aria-label="Terug naar {{ $deck->course->name }}" title="Terug naar {{ $deck->course->name }}">
            <x-player.icon><path d="M19 12H5M12 19l-7-7 7-7" /></x-player.icon>
        </a>
        <div class="min-w-0">
            <h1 class="player-title">{{ $deck->title }}</h1>
            <p class="player-meta">{{ $deck->course->code }} {{ $deck->course->name }} · v{{ $deck->version }}</p>
        </div>
    </div>

    @if($deck->slides->isNotEmpty())
        <nav class="player-controls" aria-label="Speler">
            <x-player.button action="previous" label="Vorige slide"><path d="M15 18l-6-6 6-6" /></x-player.button>
            <span class="player-counter" data-counter aria-live="polite">{{ sprintf('%02d / %02d', $number, $deck->slides->count()) }}</span>
            <x-player.button action="next" label="Volgende slide"><path d="M9 18l6-6-6-6" /></x-player.button>

            <span class="player-divider" aria-hidden="true"></span>

            @unless($presenter)
                <x-player.button action="present" label="Speaker mode" key="s"><circle cx="12" cy="12" r="9" /><path d="M10 8.5l6 3.5-6 3.5z" /></x-player.button>
            @endunless
            <x-player.button action="overview" label="Overzicht" key="g"><rect x="4" y="4" width="16" height="16" rx="2" /><path d="M4 10h16M4 15h16M10 4v16M15 4v16" /></x-player.button>

            <span class="player-divider" aria-hidden="true"></span>

            <x-player.button action="draw" label="Tekenen" key="d" aria-pressed="false"><path d="M4 20l4-1L19 8l-3-3L5 16zM14 7l3 3" /></x-player.button>
            <x-player.button action="fullscreen" label="Volledig scherm" key="f"><path d="M4 9V6a2 2 0 012-2h3M15 4h3a2 2 0 012 2v3M20 15v3a2 2 0 01-2 2h-3M9 20H6a2 2 0 01-2-2v-3" /></x-player.button>
            <x-player.button action="help" label="Sneltoetsen" key="?"><circle cx="12" cy="12" r="9" /><path d="M9.5 9.5a2.5 2.5 0 114 2c-.9.6-1.5 1.1-1.5 2M12 17h.01" /></x-player.button>
        </nav>
    @endif
</header>
