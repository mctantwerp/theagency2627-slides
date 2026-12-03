<?php

namespace App\Support\Slides\Markdown;

class EmbedUrl
{
    public static function toSource(string $url): ?string
    {
        $patterns = [
            '#^https://(?:www\.)?youtube\.com/watch\?v=([\w-]{11})(?:&\S*)?$#' => 'https://www.youtube-nocookie.com/embed/$1',
            '#^https://youtu\.be/([\w-]{11})(?:\?\S*)?$#' => 'https://www.youtube-nocookie.com/embed/$1',
            '#^https://(?:www\.)?vimeo\.com/(\d+)/?$#' => 'https://player.vimeo.com/video/$1',
            '#^https://codepen\.io/([\w-]+)/pen/([\w-]+)/?$#' => 'https://codepen.io/$1/embed/$2?default-tab=result',
        ];

        foreach ($patterns as $pattern => $replacement) {
            if (preg_match($pattern, $url)) {
                return preg_replace($pattern, $replacement, $url);
            }
        }

        return null;
    }
}
