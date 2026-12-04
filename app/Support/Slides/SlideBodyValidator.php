<?php

namespace App\Support\Slides;

use App\Models\Deck;
use App\Support\Slides\Markdown\EmbedUrl;
use App\Support\Slides\Markdown\SlideBlock;
use App\Support\Slides\Markdown\SlideBlocksExtension;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Node\Block\ListBlock;
use League\CommonMark\Extension\CommonMark\Node\Inline\Image;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\Node\Block\Document;
use League\CommonMark\Node\Node;
use League\CommonMark\Parser\MarkdownParser;

class SlideBodyValidator
{
    /** @return list<string> */
    public function validate(string $layout, ?string $body, ?Deck $deck = null): array
    {
        $nodes = $this->nodes($body ?? '');
        $blocks = array_values(array_filter($nodes, fn (Node $node): bool => $node instanceof SlideBlock));

        $errors = [];

        foreach ($blocks as $block) {
            $errors = [...$errors, ...$this->blockErrors($layout, $block)];
        }

        return array_values(array_unique([
            ...$errors,
            ...$this->imageErrors($nodes, $deck),
            ...$this->layoutErrors($layout, $nodes, $blocks),
        ]));
    }

    /**
     * @param  list<Node>  $nodes
     * @return list<string>
     */
    private function imageErrors(array $nodes, ?Deck $deck): array
    {
        $errors = [];

        foreach ($nodes as $node) {
            if (! $node instanceof Image) {
                continue;
            }

            if (! str_starts_with($node->getUrl(), 'media:')) {
                if ($node->firstChild() === null) {
                    $errors[] = 'Elke afbeelding heeft een alt-tekst nodig.';
                }

                continue;
            }

            if (! $deck) {
                continue;
            }

            $name = rawurldecode(substr($node->getUrl(), 6));

            if ($deck->images()->where('name', $name)->doesntExist()) {
                $errors[] = "De afbeelding \"{$name}\" bestaat niet in dit deck.";
            }
        }

        return $errors;
    }

    /** @return list<Node> */
    private function nodes(string $body): array
    {
        $environment = new Environment;
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new TableExtension);
        $environment->addExtension(new SlideBlocksExtension);

        return $this->descendants((new MarkdownParser($environment))->parse($body));
    }

    /** @return list<Node> */
    private function descendants(Document $document): array
    {
        $nodes = [];

        foreach ($document->iterator() as $node) {
            $nodes[] = $node;
        }

        return $nodes;
    }

    /** @return list<string> */
    private function blockErrors(string $layout, SlideBlock $block): array
    {
        $allowedLayouts = [
            'column' => ['columns'],
            'card' => ['cards'],
            'callout' => ['callout', 'agenda', 'statement', 'columns', 'cards', 'media', 'code'],
            'embed' => ['media'],
        ];

        if (! array_key_exists($block->type, $allowedLayouts)) {
            return ["Onbekend blok \"{$block->type}\". Gebruik column, card, callout of embed."];
        }

        $errors = [];

        if (! in_array($layout, $allowedLayouts[$block->type])) {
            $errors[] = "Het blok \"{$block->type}\" kan niet in de layout \"{$layout}\".";
        }

        if (! $block->isClosed) {
            $errors[] = "Het blok \"{$block->type}\" is niet afgesloten met \":::\".";
        }

        $parent = $block->parent();

        if ($parent instanceof SlideBlock) {
            $errors[] = "Blokken kunnen niet in elkaar staan (\"{$block->type}\" in \"{$parent->type}\").";
        }

        if (in_array($block->type, ['column', 'card'])) {
            if ($block->argument === '') {
                $errors[] = "Elk \"{$block->type}\"-blok heeft een kop nodig.";
            }
        }

        if ($block->type === 'embed') {
            if (EmbedUrl::toSource($block->argument) === null) {
                $errors[] = "Deze embed is niet toegelaten: {$block->argument}. Alleen YouTube, Vimeo en CodePen via https.";
            }
        }

        return $errors;
    }

    /**
     * @param  list<Node>  $nodes
     * @param  list<SlideBlock>  $blocks
     * @return list<string>
     */
    private function layoutErrors(string $layout, array $nodes, array $blocks): array
    {
        $count = fn (string $type): int => count(array_filter($blocks, fn (SlideBlock $block): bool => $block->type === $type));
        $contains = fn (callable $test): bool => array_filter($nodes, $test) !== [];

        if ($layout === 'columns') {
            $columns = $count('column');

            if ($columns < 2 || $columns > 3) {
                return ["De layout \"columns\" heeft 2 of 3 \"column\"-blokken nodig, gevonden: {$columns}."];
            }
        }

        if ($layout === 'cards') {
            $cards = $count('card');

            if ($cards < 2 || $cards > 6) {
                return ["De layout \"cards\" heeft 2 tot 6 \"card\"-blokken nodig, gevonden: {$cards}."];
            }
        }

        if ($layout === 'callout') {
            if ($count('callout') === 0) {
                return ['De layout "callout" heeft minstens één "callout"-blok nodig.'];
            }
        }

        if ($layout === 'agenda') {
            if (! $contains(fn (Node $node): bool => $node instanceof ListBlock && $node->getListData()->type === ListBlock::TYPE_ORDERED)) {
                return ['De layout "agenda" heeft een genummerde lijst nodig.'];
            }
        }

        if ($layout === 'code') {
            if (! $contains(fn (Node $node): bool => $node instanceof FencedCode)) {
                return ['De layout "code" heeft een codeblok nodig.'];
            }
        }

        if ($layout === 'page') {
            if (count(array_filter($nodes, fn (Node $node): bool => $node instanceof Image)) !== 1) {
                return ['De layout "page" heeft precies één afbeelding nodig.'];
            }
        }

        if ($layout === 'media') {
            if ($count('embed') === 0 && ! $contains(fn (Node $node): bool => $node instanceof Image)) {
                return ['De layout "media" heeft een embed of afbeelding nodig.'];
            }
        }

        return [];
    }
}
