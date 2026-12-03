<?php

namespace App\Support\Search;

use Illuminate\Support\Str;

class Snippet
{
    public function make(?string $markdown, string $term): string
    {
        $text = Str::of($markdown ?? '')
            ->replaceMatches('/^\s*:::[ \t]*embed.*$/m', ' ')
            ->replaceMatches('/^\s*:::[ \t]*[a-z]*/m', ' ')
            ->replaceMatches('/^\s*```.*$/m', ' ')
            ->replaceMatches('/!?\[([^\]]*)\]\([^)]*\)/', '$1')
            ->replaceMatches('/^\s*(?:[-*+]|\d+\.|#{1,6})\s+/m', '')
            ->replaceMatches('/\*\*|__|`/', '')
            ->squish()
            ->toString();

        if (mb_strlen($text) <= 160) {
            return $text;
        }

        $firstWord = Str::of($term)->squish()->explode(' ')->first();
        $found = $firstWord ? mb_stripos($text, $firstWord) : false;
        $start = max(($found ?: 0) - 60, 0);
        $part = trim(mb_substr($text, $start, 160));
        $before = $start > 0 ? '…' : '';
        $after = $start + 160 < mb_strlen($text) ? '…' : '';

        return "{$before}{$part}{$after}";
    }
}
