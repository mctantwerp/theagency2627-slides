<div class="slide-frame">
    <article class="slide layout-{{ $layout }}" style="--accent: var(--color-kdg-{{ $deck->course->color }})">
        @if(in_array($layout, ['title', 'closing']))
            <span class="slide-watermark" aria-hidden="true">KdG</span>
        @endif

        <header class="slide-header">
            <span class="slide-marker" aria-hidden="true"></span>
            Multimedia &amp; Creatieve Technologie · {{ $deck->course->code }} {{ $deck->course->name }}
        </header>

        <div class="slide-content">
            @includeFirst(["slides.layouts.{$layout}", 'slides.layouts.default'])
        </div>

        <footer class="slide-footer">
            <img
                class="slide-logo"
                src="{{ asset($layout === 'closing' ? 'images/kdg/logo-white.png' : 'images/kdg/logo-black.png') }}"
                alt="Karel de Grote Hogeschool"
            >
            <p>
                {{ $deck->title }} · v{{ $deck->version }}
                <span class="slide-page">{{ sprintf('%02d', $number) }} / {{ sprintf('%02d', $total) }}</span>
            </p>
        </footer>
    </article>
</div>
