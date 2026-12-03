<?php

namespace App\Support\Slides;

use Spatie\LaravelMarkdown\MarkdownRenderer;

class SlideMarkdown
{
    public function __construct(
        private readonly MarkdownRenderer $renderer,
    ) {}

    public function toHtml(?string $markdown): string
    {
        if (blank($markdown)) {
            return '';
        }

        return $this->renderer->toHtml($markdown);
    }
}
