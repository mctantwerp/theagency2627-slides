<?php

namespace App\Support\Slides\Markdown;

use League\CommonMark\Node\Block\AbstractBlock;

class SlideBlock extends AbstractBlock
{
    public bool $isClosed = false;

    public function __construct(
        public readonly string $type,
        public readonly string $argument,
    ) {
        parent::__construct();
    }
}
