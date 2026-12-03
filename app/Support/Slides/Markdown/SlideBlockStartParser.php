<?php

namespace App\Support\Slides\Markdown;

use League\CommonMark\Parser\Block\BlockStart;
use League\CommonMark\Parser\Block\BlockStartParserInterface;
use League\CommonMark\Parser\Cursor;
use League\CommonMark\Parser\MarkdownParserStateInterface;

class SlideBlockStartParser implements BlockStartParserInterface
{
    public function tryStart(Cursor $cursor, MarkdownParserStateInterface $parserState): ?BlockStart
    {
        if ($cursor->isIndented()) {
            return BlockStart::none();
        }

        if (! preg_match('/^\s*:::[ \t]*([a-zA-Z]+)(?:[ \t]+(.*))?$/', $cursor->getRemainder(), $matches)) {
            return BlockStart::none();
        }

        $cursor->advanceToEnd();

        $block = new SlideBlock(strtolower($matches[1]), trim($matches[2] ?? ''));

        return BlockStart::of(new SlideBlockContinueParser($block))->at($cursor);
    }
}
