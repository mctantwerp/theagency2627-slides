<?php

namespace App\Support\Export;

use App\Models\Deck;
use App\Models\Slide;
use Illuminate\Support\Collection;
use RuntimeException;

class ExportDocument
{
    public function __construct(
        private readonly ExportStyles $styles,
        private readonly AssetInliner $assets,
    ) {}

    /** All slides, one per page. */
    public function pdf(Deck $deck, bool $withNotes): string
    {
        return $this->render($deck, $this->slides($deck), 'pdf', $withNotes);
    }

    /**
     * Slides stacked under each other at 1920 by 1080, for screenshots.
     *
     * @param  Collection<int, array{slide: Slide, number: int, section: int}>  $slides
     */
    public function stack(Deck $deck, Collection $slides): string
    {
        return $this->render($deck, $slides, 'stack', false);
    }

    /** @return Collection<int, array{slide: Slide, number: int, section: int}> */
    public function slides(Deck $deck): Collection
    {
        $section = 0;
        $slides = $deck->slides()->with('layout')->get()->values();

        if ($slides->isEmpty()) {
            throw new RuntimeException('Een deck zonder slides kan niet geëxporteerd worden.');
        }

        $entries = [];

        foreach ($slides as $index => $slide) {
            if ($slide->layout->key === 'section') {
                $section++;
            }

            $entries[] = ['slide' => $slide, 'number' => $index + 1, 'section' => $section];
        }

        return collect($entries);
    }

    /** @param Collection<int, array{slide: Slide, number: int, section: int}> $slides */
    private function render(Deck $deck, Collection $slides, string $mode, bool $withNotes): string
    {
        $html = view('exports.document', [
            'deck' => $deck->loadMissing('course'),
            'slides' => $slides,
            'total' => $deck->slides()->count(),
            'mode' => $mode,
            'withNotes' => $withNotes,
            'css' => $this->styles->css(),
        ])->render();

        return $this->assets->inline($this->linkEmbeds($html));
    }

    /** A video cannot play on paper, so it becomes a link. */
    private function linkEmbeds(string $html): string
    {
        return (string) preg_replace_callback(
            '#<div class="slide-embed"><iframe src="([^"]+)".*?</iframe></div>#s',
            function (array $matches): string {
                $url = str_replace(
                    ['www.youtube-nocookie.com/embed/', 'player.vimeo.com/video/', '/embed/', '?default-tab=result'],
                    ['youtu.be/', 'vimeo.com/', '/pen/', ''],
                    $matches[1],
                );

                return "<a class=\"export-embed\" href=\"{$url}\">&#9654; {$url}</a>";
            },
            $html,
        );
    }
}
