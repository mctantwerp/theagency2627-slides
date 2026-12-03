<?php

namespace App\Support\Export;

use Illuminate\Support\Facades\Storage;

class AssetInliner
{
    /** @var array<string, string> */
    private array $types = [
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'otf' => 'font/otf',
    ];

    /**
     * Replaces references to our own files with their contents, so Chrome never has to reach the site.
     */
    public function inline(string $html): string
    {
        $html = (string) preg_replace('/\s(?:srcset|sizes)="[^"]*"/', '', $html);

        $html = (string) preg_replace_callback(
            '/\bsrc="([^"]+)"/',
            fn (array $matches): string => 'src="'.($this->dataUri(html_entity_decode($matches[1])) ?? $matches[1]).'"',
            $html,
        );

        return (string) preg_replace_callback(
            '/url\(\s*([\'"]?)([^\'")]+)\1\s*\)/',
            function (array $matches): string {
                $data = $this->dataUri($matches[2]);

                return $data ? "url('{$data}')" : $matches[0];
            },
            $html,
        );
    }

    private function dataUri(string $url): ?string
    {
        $host = parse_url($url, PHP_URL_HOST);

        if ($host && $host !== parse_url((string) config('app.url'), PHP_URL_HOST)) {
            return null;
        }

        $path = rawurldecode((string) parse_url($url, PHP_URL_PATH));
        $type = $this->types[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? null;

        if (! $type || str_contains($path, '..')) {
            return null;
        }

        $file = $this->file($path);

        if (! $file || ! is_file($file)) {
            return null;
        }

        return "data:{$type};base64,".base64_encode((string) file_get_contents($file));
    }

    private function file(string $path): ?string
    {
        if (str_starts_with($path, '/storage/')) {
            return Storage::disk('public')->path(substr($path, strlen('/storage/')));
        }

        if (str_starts_with($path, '/images/') || str_starts_with($path, '/build/')) {
            return public_path(ltrim($path, '/'));
        }

        return null;
    }
}
