<?php

namespace App\Support\Slides\Markdown;

use League\CommonMark\Environment\EnvironmentBuilderInterface;
use League\CommonMark\Extension\ExtensionInterface;

class SlideBlocksExtension implements ExtensionInterface
{
    public function register(EnvironmentBuilderInterface $environment): void
    {
        $environment->addBlockStartParser(new SlideBlockStartParser, 100);
        $environment->addRenderer(SlideBlock::class, new SlideBlockRenderer);
    }
}
