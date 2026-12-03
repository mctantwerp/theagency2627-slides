<?php

use App\Support\Slides\SlideBodyValidator;

function slideErrors(string $layout, ?string $body): array
{
    return app(SlideBodyValidator::class)->validate($layout, $body);
}

it('accepts two or three columns', function () {
    expect(slideErrors('columns', "::: column A\nx\n:::\n\n::: column B\ny\n:::"))->toBe([]);
});

it('rejects a wrong number of columns', function () {
    expect(slideErrors('columns', "::: column A\nx\n:::"))->toContain('De layout "columns" heeft 2 of 3 "column"-blokken nodig, gevonden: 1.');
});

it('rejects a block without a closing line', function () {
    expect(slideErrors('callout', "::: callout A\nx"))->toContain('Het blok "callout" is niet afgesloten met ":::".');
});

it('rejects blocks inside blocks', function () {
    expect(slideErrors('columns', "::: column A\n::: column B\n:::\n:::"))->toContain('Blokken kunnen niet in elkaar staan ("column" in "column").');
});

it('rejects unknown blocks', function () {
    expect(slideErrors('statement', "::: kolom A\nx\n:::"))->toContain('Onbekend blok "kolom". Gebruik column, card, callout of embed.');
});

it('rejects a block that does not belong to the layout', function () {
    expect(slideErrors('statement', "::: card A\nx\n:::"))->toContain('Het blok "card" kan niet in de layout "statement".');
});

it('requires a heading on columns and cards', function () {
    expect(slideErrors('cards', "::: card\nx\n:::\n\n::: card B\ny\n:::"))->toContain('Elk "card"-blok heeft een kop nodig.');
});

it('rejects embeds from other sites', function () {
    expect(slideErrors('media', "::: embed https://evil.example.com/x\n:::"))->toContain('Deze embed is niet toegelaten: https://evil.example.com/x. Alleen YouTube, Vimeo en CodePen via https.');
});

it('requires the content that a layout is built around', function (string $layout, string $message) {
    expect(slideErrors($layout, 'gewone tekst'))->toContain($message);
})->with([
    ['agenda', 'De layout "agenda" heeft een genummerde lijst nodig.'],
    ['callout', 'De layout "callout" heeft minstens één "callout"-blok nodig.'],
    ['code', 'De layout "code" heeft een codeblok nodig.'],
    ['media', 'De layout "media" heeft een embed of afbeelding nodig.'],
    ['cards', 'De layout "cards" heeft 2 tot 6 "card"-blokken nodig, gevonden: 0.'],
]);

it('ignores block syntax inside a code block', function () {
    expect(slideErrors('code', "```md\n::: card\n```"))->toBe([]);
});

it('allows an empty body where nothing is required', function () {
    expect(slideErrors('title', null))->toBe([]);
});
