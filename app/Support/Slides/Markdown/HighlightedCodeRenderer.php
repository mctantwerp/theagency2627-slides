<?php

namespace App\Support\Slides\Markdown;

use InvalidArgumentException;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Renderer\Block\FencedCodeRenderer;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use Stringable;
use Symfony\Component\Process\Exception\RuntimeException;

class HighlightedCodeRenderer implements NodeRendererInterface
{
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): Stringable|string
    {
        if (! $node instanceof FencedCode) {
            throw new InvalidArgumentException('Expected a fenced code block.');
        }

        try {
            return (new NodeShiki)->highlightCode(
                $node->getLiteral(),
                $node->getInfoWords()[0] ?? '' ?: 'text',
                config('markdown.code_highlighting.theme'),
            );
        } catch (RuntimeException $exception) {
            report($exception);

            return (new FencedCodeRenderer)->render($node, $childRenderer);
        }
    }
}
