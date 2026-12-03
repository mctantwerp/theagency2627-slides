<?php

namespace App\Support\Slides\Markdown;

use App\Support\NodeBinary;
use Spatie\ShikiPhp\Shiki;
use Symfony\Component\Process\Process;

class NodeShiki extends Shiki
{
    /** @param mixed ...$arguments */
    protected function callShiki(...$arguments): string
    {
        $process = new Process(
            [(new NodeBinary)->path(), 'shiki.js'],
            $this->getWorkingDirPath(),
            null,
            json_encode(array_values($arguments), JSON_THROW_ON_ERROR),
        );

        return $process->mustRun()->getOutput();
    }
}
