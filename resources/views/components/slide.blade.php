<div class="slide-frame">
    <article
        class="slide layout-{{ $layout }}"
        style="--accent: {{ $accent }}; --on-accent: {{ $onAccent }};@if($theme->fontFamily('title_font')) --slide-title-font: '{{ $theme->fontFamily('title_font') }}';@endif @if($theme->fontFamily('body_font')) --slide-body-font: '{{ $theme->fontFamily('body_font') }}';@endif"
    >
        @if($layout === 'page')
            {{-- An imported page brings its own design. --}}
            <h2 class="sr-only">{{ $title }}</h2>
            <div class="slide-content">{!! $body !!}</div>
        @else
            @if(in_array($layout, ['title', 'closing']) && $theme->watermark_text)
                <span class="slide-watermark" aria-hidden="true">{{ $theme->watermark_text }}</span>
            @endif

            <header class="slide-header">
                <span class="slide-marker" aria-hidden="true"></span>
                {{ $theme->header_text }} · {{ $deck->course->code }} {{ $deck->course->name }}
            </header>

            <div class="slide-content">
                @includeFirst(["slides.layouts.{$layout}", 'slides.layouts.default'])
            </div>

            <footer class="slide-footer">
                @if($logo)
                    <img class="slide-logo" src="{{ $logo }}" alt="{{ $theme->name }}">
                @else
                    <span></span>
                @endif
                <p>
                    {{ $deck->title }} · v{{ $deck->version }}
                    <span class="slide-page">{{ sprintf('%02d', $number) }} / {{ sprintf('%02d', $total) }}</span>
                </p>
            </footer>
        @endif
    </article>
</div>
