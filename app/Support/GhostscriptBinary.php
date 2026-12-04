<?php

namespace App\Support;

use RuntimeException;

/**
 * Finds Ghostscript without any configuration, also under PHP-FPM or a queue worker.
 */
class GhostscriptBinary
{
    /** @param list<string> $systemDirectories */
    public function __construct(
        private readonly ?string $searchPath = null,
        private readonly array $systemDirectories = ['/opt/homebrew/bin', '/usr/local/bin', '/usr/bin'],
    ) {}

    public function path(): string
    {
        $fromPath = array_filter(explode(PATH_SEPARATOR, $this->searchPath ?? (string) getenv('PATH')));

        foreach ([...$fromPath, ...$this->systemDirectories] as $directory) {
            if (is_executable("{$directory}/gs")) {
                return "{$directory}/gs";
            }
        }

        throw new RuntimeException('Ghostscript is niet gevonden. Installeer het met "brew install ghostscript" of "apt install ghostscript".');
    }
}
