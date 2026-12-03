<?php

namespace App\Support\Export;

class ArchiveResult
{
    /** @param array<string, string> $failures Reason per deck slug. */
    public function __construct(
        public readonly string $path,
        public readonly int $exported,
        public readonly array $failures,
    ) {}
}
