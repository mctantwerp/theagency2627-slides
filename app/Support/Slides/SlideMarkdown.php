<?php

namespace App\Support\Slides;

use App\Models\Deck;
use Spatie\LaravelMarkdown\MarkdownRenderer;

class SlideMarkdown
{
    public function __construct(
        private readonly MarkdownRenderer $renderer,
        private readonly MediaReferences $mediaReferences,
    ) {}

    public function toHtml(?string $markdown, ?Deck $deck = null): string
    {
        if (blank($markdown)) {
            return '';
        }

        return $this->mediaReferences->resolve($this->renderer->toHtml($markdown), $deck);
    }
}
