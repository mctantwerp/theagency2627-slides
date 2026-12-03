<?php

namespace App\Support\Slides\Markdown;

use InvalidArgumentException;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\HtmlElement;
use League\CommonMark\Util\Xml;

class SlideBlockRenderer implements NodeRendererInterface
{
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): HtmlElement|string
    {
        if (! $node instanceof SlideBlock) {
            throw new InvalidArgumentException('Expected a slide block.');
        }

        if ($node->type === 'embed') {
            return $this->renderEmbed($node);
        }

        $content = $childRenderer->renderNodes($node->children());

        if (! in_array($node->type, ['column', 'card', 'callout'])) {
            return $content;
        }

        $heading = $node->argument === ''
            ? ''
            : new HtmlElement('h3', [], Xml::escape($node->argument));

        return new HtmlElement('div', ['class' => "slide-{$node->type}"], "{$heading}\n{$content}");
    }

    private function renderEmbed(SlideBlock $block): HtmlElement|string
    {
        $source = EmbedUrl::toSource($block->argument);

        if ($source === null) {
            return '';
        }

        $frame = new HtmlElement('iframe', [
            'src' => $source,
            'title' => 'Ingesloten inhoud',
            'loading' => 'lazy',
            'allow' => 'fullscreen; picture-in-picture',
            'referrerpolicy' => 'strict-origin-when-cross-origin',
        ], '');

        return new HtmlElement('div', ['class' => 'slide-embed'], $frame);
    }
}
