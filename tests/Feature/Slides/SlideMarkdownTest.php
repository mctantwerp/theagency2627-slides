<?php

use App\Support\Slides\SlideMarkdown;

function renderSlide(string $markdown): string
{
    return app(SlideMarkdown::class)->toHtml($markdown);
}

it('renders columns with a heading and markdown content', function () {
    $html = renderSlide("::: column Links\n- een\n:::\n\n::: column Rechts\n**twee**\n:::");

    expect(substr_count($html, 'class="slide-column"'))->toBe(2)
        ->and($html)->toContain('<h3>Links</h3>', '<li>een</li>', '<strong>twee</strong>');
});

it('renders cards and callouts', function () {
    $html = renderSlide("::: card Kaart\ntekst\n:::\n\n::: callout Let op\ninfo\n:::");

    expect($html)->toContain('class="slide-card"', 'class="slide-callout"', '<h3>Let op</h3>');
});

it('escapes html in a block heading', function () {
    expect(renderSlide("::: card <script>x</script>\ny\n:::"))->not->toContain('<script>');
});

it('renders tables', function () {
    expect(renderSlide("| a | b |\n|---|---|\n| 1 | 2 |"))->toContain('<table>', '<td>2</td>');
});

it('highlights code with shiki', function () {
    expect(renderSlide("```php\necho 1;\n```"))->toContain('class="shiki');
});

it('strips raw html and unsafe links', function () {
    $html = renderSlide("<script>alert(1)</script>\n\n<img src=x onerror=alert(1)>\n\n[klik](javascript:alert(1))");

    expect($html)->not->toContain('<script', 'onerror', 'javascript:');
});

it('embeds allowed video and codepen urls', function (string $url, string $source) {
    expect(renderSlide("::: embed {$url}\n:::"))->toContain('<iframe', "src=\"{$source}\"");
})->with([
    ['https://www.youtube.com/watch?v=aqz-KE-bpKQ', 'https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ'],
    ['https://youtu.be/aqz-KE-bpKQ', 'https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ'],
    ['https://vimeo.com/76979871', 'https://player.vimeo.com/video/76979871'],
    ['https://codepen.io/team/pen/abcDEF', 'https://codepen.io/team/embed/abcDEF?default-tab=result'],
]);

it('never creates an iframe for other urls', function (string $url) {
    expect(renderSlide("::: embed {$url}\n:::"))->not->toContain('<iframe');
})->with([
    'https://evil.example.com/watch?v=aqz-KE-bpKQ',
    'https://youtube.com.evil.example/watch?v=aqz-KE-bpKQ',
    'http://www.youtube.com/watch?v=aqz-KE-bpKQ',
    'javascript:alert(1)',
]);

it('keeps a normal code block when highlighting fails', function () {
    config()->set('services.node.binary', '/does/not/exist/node');
    config()->set('markdown.cache_store', false);

    expect(renderSlide("```php\necho 1;\n```"))->toContain('<pre><code class="language-php">echo 1;');
});
