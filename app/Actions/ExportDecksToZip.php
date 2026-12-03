<?php

namespace App\Actions;

use App\Models\Deck;
use App\Support\Export\ArchiveResult;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;
use ZipArchive;

class ExportDecksToZip
{
    public function __construct(
        private readonly ExportDeckToPdf $toPdf,
        private readonly ExportDeckToPptx $toPptx,
    ) {}

    /**
     * One broken deck never costs the copy of all the others: it is listed instead.
     *
     * @param  Collection<int, Deck>  $decks
     * @param  (callable(Deck): void)|null  $before
     */
    public function execute(Collection $decks, ?callable $before = null): ArchiveResult
    {
        $path = 'exports/lessen-'.now()->format('Y-m-d-His').'-'.Str::lower(Str::random(4)).'.zip';
        Storage::disk('local')->makeDirectory('exports');
        $zip = new ZipArchive;

        if ($zip->open(Storage::disk('local')->path($path), ZipArchive::CREATE) !== true) {
            throw new RuntimeException('De zip kon niet aangemaakt worden.');
        }

        $failures = [];
        $exported = 0;

        foreach ($decks->load('course') as $deck) {
            // Nothing to copy yet, which is not a failure.
            if ($deck->slides()->doesntExist()) {
                continue;
            }

            if ($before) {
                $before($deck);
            }

            try {
                // Both files are made before either is added, so a deck is never half in the zip.
                $files = [$this->toPdf->execute($deck, withNotes: true), $this->toPptx->execute($deck)];
            } catch (Throwable $exception) {
                report($exception);
                $failures[$deck->slug] = $exception->getMessage();

                continue;
            }

            $folder = $this->folder($deck);

            foreach ($files as $file) {
                $zip->addFromString("{$folder}/{$file->name}", $file->contents);
            }

            $exported++;
        }

        if ($failures !== []) {
            $zip->addFromString('FOUTEN.txt', collect($failures)->map(fn (string $reason, string $slug): string => "{$slug}: {$reason}")->implode("\n"));
        }

        if ($zip->count() === 0) {
            $zip->addFromString('LEEG.txt', 'Er waren geen decks om te exporteren.');
        }

        $zip->close();

        return new ArchiveResult($path, $exported, $failures);
    }

    private function folder(Deck $deck): string
    {
        $name = "{$deck->course->code} {$deck->course->name}";

        return trim((string) preg_replace('#[\\\\/:*?"<>|]+#', '-', $name), ' .');
    }
}
