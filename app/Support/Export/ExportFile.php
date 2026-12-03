<?php

namespace App\Support\Export;

use App\Models\Deck;

class ExportFile
{
    public function __construct(
        public readonly string $name,
        public readonly string $contents,
    ) {}

    public static function nameFor(Deck $deck, string $extension, string $suffix = ''): string
    {
        return "{$deck->slug}-v{$deck->version}{$suffix}.{$extension}";
    }
}
