<?php

namespace App\Support\Slides\Markdown;

use Spatie\ShikiPhp\Shiki;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * PHP-FPM does not share the shell's PATH, so the Node binary has to be configurable.
 */
class NodeShiki extends Shiki
{
    /** @param mixed ...$arguments */
    protected function callShiki(...$arguments): string
    {
        $process = new Process(
            [config('services.node.binary') ?: (new ExecutableFinder)->find('node', 'node'), 'shiki.js'],
            $this->getWorkingDirPath(),
            null,
            json_encode(array_values($arguments), JSON_THROW_ON_ERROR),
        );

        return $process->mustRun()->getOutput();
    }
}
