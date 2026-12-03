<?php

namespace App\Actions;

use App\Models\Deck;
use App\Support\Export\ExportDocument;
use App\Support\Export\ExportFile;
use App\Support\Export\SlideRenderer;

class ExportDeckToPdf
{
    public function __construct(
        private readonly ExportDocument $document,
        private readonly SlideRenderer $renderer,
    ) {}

    public function execute(Deck $deck, bool $withNotes = false): ExportFile
    {
        // 13.33 by 7.5 inch, the 16:9 slide size. Notes get extra room below it.
        $height = $withNotes ? 270.0 : 190.5;

        return new ExportFile(
            ExportFile::nameFor($deck, 'pdf', $withNotes ? '-notities' : ''),
            $this->renderer->pdf($this->document->pdf($deck, $withNotes), 338.67, $height),
        );
    }
}
