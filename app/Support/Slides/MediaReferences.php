<?php

namespace App\Support\Slides;

use App\Models\Deck;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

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

    private function tag(Media $image, string $escapedAlt): string
    {
        $alt = $escapedAlt === '' ? e($image->getCustomProperty('alt')) : $escapedAlt;
        $source = e($image->getUrl('web'));
        $sources = e($image->getSrcset('web'));
        $width = (int) $image->getCustomProperty('width');
        $height = (int) $image->getCustomProperty('height');

        return "<img src=\"{$source}\" srcset=\"{$sources}\" sizes=\"(max-width: 800px) 100vw, 60vw\" width=\"{$width}\" height=\"{$height}\" alt=\"{$alt}\" loading=\"lazy\">";
    }
}
