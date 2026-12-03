<?php

namespace App\Support\Slides;

use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;

class SlidePreview
{
    public function document(Deck $deck, ?int $layoutId, ?string $title, ?string $body, int $number, int $total): string
    {
        $layout = Layout::find($layoutId);

        if (! $layout) {
            return '';
        }

        $slide = new Slide(['title' => $title ?? '', 'body' => $body]);
        $slide->setRelation('layout', $layout);

        return view('slides.preview', [
            'deck' => $deck,
            'slide' => $slide,
            'number' => $number,
            'total' => $total,
        ])->render();
    }
}
