<?php

namespace App\Support\Slides;

use App\Models\Deck;
use App\Models\Image;

class MediaReferences
{
    /**
     * Runs on rendered HTML because the Markdown cache is shared between decks.
     */
    public function resolve(string $html, ?Deck $deck): string
    {
        if (! str_contains($html, 'src="media:')) {
            return $html;
        }

        return preg_replace_callback(
            '/<img src="media:([^"]*)" alt="([^"]*)"[^>]*>/',
            function (array $matches) use ($deck): string {
                $name = rawurldecode(html_entity_decode($matches[1]));
                $image = $deck?->images()->where('name', $name)->first();

                if (! $image) {
                    return '<span class="slide-missing">Afbeelding niet gevonden: '.e($name).'</span>';
                }

                return $this->tag($image, $matches[2]);
            },
            $html,
        ) ?? $html;
    }

    private function tag(Image $image, string $escapedAlt): string
    {
        $alt = $escapedAlt === '' ? e($image->alt) : $escapedAlt;
        $source = e($image->url());
        $sources = e($image->srcset());

        return "<img src=\"{$source}\" srcset=\"{$sources}\" sizes=\"(max-width: 800px) 100vw, 60vw\" width=\"{$image->width}\" height=\"{$image->height}\" alt=\"{$alt}\" loading=\"lazy\">";
    }
}
