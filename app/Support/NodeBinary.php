<?php

namespace App\Support;

/**
 * Finds Node without any configuration, also under PHP-FPM, which does not share the shell's PATH.
 */
class NodeBinary
{
    /** @param list<string> $systemDirectories */
    public function __construct(
        private readonly ?string $searchPath = null,
        private readonly ?string $home = null,
        private readonly array $systemDirectories = ['/opt/homebrew/bin', '/usr/local/bin', '/usr/bin'],
    ) {}

    public function path(): string
    {
        if ($configured = config('services.node.binary')) {
            return $configured;
        }

        $fromPath = array_filter(explode(PATH_SEPARATOR, $this->searchPath ?? (string) getenv('PATH')));

        foreach ([...$fromPath, ...$this->versionManagerDirectories(), ...$this->systemDirectories] as $directory) {
            if (is_executable("{$directory}/node")) {
                return "{$directory}/node";
            }
        }

        return 'node';
    }

    /** @return list<string> Newest version first. */
    private function versionManagerDirectories(): array
    {
        $home = $this->home ?? $this->homeDirectory();
        $directories = [];

        foreach (['Library/Application Support/Herd/config/nvm/versions/node', '.nvm/versions/node'] as $root) {
            $versions = is_dir("{$home}/{$root}") ? array_diff(scandir("{$home}/{$root}") ?: [], ['.', '..']) : [];
            usort($versions, fn (string $first, string $second): int => version_compare(ltrim($second, 'v'), ltrim($first, 'v')));

            foreach ($versions as $version) {
                $directories[] = "{$home}/{$root}/{$version}/bin";
            }
        }

        return $directories;
    }

    private function homeDirectory(): string
    {
        if ($home = getenv('HOME')) {
            return $home;
        }

        if (! function_exists('posix_getpwuid')) {
            return '';
        }

        return posix_getpwuid(posix_geteuid())['dir'] ?? '';
    }
}
