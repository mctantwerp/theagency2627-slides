<?php

namespace App\View\Components;

use App\Models\Deck;
use App\Models\Slide as SlideModel;
use App\Support\Slides\SlideMarkdown;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Slide extends Component
{
    public function __construct(
        public Deck $deck,
        public SlideModel $slide,
        public int $number,
        public int $total,
        public ?int $sectionNumber = null,
    ) {}

    public function render(): View
    {
        return view('components.slide', [
            'layout' => $this->slide->layout->key,
            'title' => rtrim($this->slide->title, '.'),
            'body' => app(SlideMarkdown::class)->toHtml($this->slide->body, $this->deck),
        ]);
    }
}
