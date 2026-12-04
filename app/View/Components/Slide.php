<?php

namespace App\View\Components;

use App\Models\BrandingColor;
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
        $theme = $this->deck->course->theme();
        $accent = $this->deck->course->accent();
        $onAccent = BrandingColor::textOn($accent);
        $layout = $this->slide->layout->key;

        // The logo must match what is behind it.
        $isDarkBackground = $layout === 'closing' || ($layout === 'section' && $onAccent === '#ffffff');

        return view('components.slide', [
            'theme' => $theme,
            'accent' => $accent,
            'onAccent' => $onAccent,
            'logo' => $theme->logoUrl($isDarkBackground),
            'layout' => $layout,
            'title' => rtrim($this->slide->title, '.'),
            'body' => $this->body($layout),
        ]);
    }

    private function body(string $layout): string
    {
        $html = app(SlideMarkdown::class)->toHtml($this->slide->body, $this->deck);

        if ($layout !== 'page') {
            return $html;
        }

        // A page fills the whole screen, so the browser needs the larger picture.
        return (string) preg_replace('/ sizes="[^"]*"/', ' sizes="100vw"', $html);
    }
}
