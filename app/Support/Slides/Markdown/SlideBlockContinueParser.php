<?php

namespace App\Support\Slides\Markdown;

use League\CommonMark\Node\Block\AbstractBlock;
use League\CommonMark\Parser\Block\AbstractBlockContinueParser;
use League\CommonMark\Parser\Block\BlockContinue;
use League\CommonMark\Parser\Block\BlockContinueParserInterface;
use League\CommonMark\Parser\Cursor;

class SlideBlockContinueParser extends AbstractBlockContinueParser
{
    public function __construct(
        private readonly SlideBlock $block,
    ) {}

    public function getBlock(): SlideBlock
    {
        return $this->block;
    }

    public function isContainer(): bool
    {
        return true;
    }

    public function canContain(AbstractBlock $childBlock): bool
    {
        return true;
    }

    public function tryContinue(Cursor $cursor, BlockContinueParserInterface $activeBlockParser): ?BlockContinue
    {
        if (! $cursor->isIndented()) {
            if (trim($cursor->getRemainder()) === ':::') {
                $this->block->isClosed = true;

                return BlockContinue::finished();
            }
        }

        return BlockContinue::at($cursor);
    }
}
