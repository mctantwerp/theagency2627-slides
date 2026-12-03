<?php

namespace App\Support\Export;

use RuntimeException;

class ExportStyles
{
    /**
     * The built stylesheets, also while the Vite dev server is running.
     */
    public function css(): string
    {
        $manifest = public_path('build/manifest.json');

        if (! is_file($manifest)) {
            throw new RuntimeException('Voer eerst "npm run build" uit: de export gebruikt de gebouwde stijlen.');
        }

        /** @var array<string, array{file: string}> $entries */
        $entries = json_decode((string) file_get_contents($manifest), true, flags: JSON_THROW_ON_ERROR);

        $styles = [];

        foreach ($entries as $entry) {
            if (str_ends_with($entry['file'], '.css')) {
                $styles[] = (string) file_get_contents(public_path("build/{$entry['file']}"));
            }
        }

        return implode("\n", $styles);
    }
}
