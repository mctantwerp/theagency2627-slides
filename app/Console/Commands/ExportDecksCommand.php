<?php

namespace App\Console\Commands;

use App\Actions\ExportDecksToZip;
use App\Models\Deck;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ExportDecksCommand extends Command
{
    protected $signature = 'decks:export';

    protected $description = 'Export every deck as PDF and PPTX into one zip';

    public function handle(ExportDecksToZip $export): int
    {
        $result = $export->execute(
            Deck::orderBy('slug')->get(),
            fn (Deck $deck) => $this->info("Exporting deck `{$deck->slug}`..."),
        );

        $this->comment("Exported {$result->exported} decks to ".Storage::disk('local')->path($result->path));

        foreach ($result->failures as $slug => $reason) {
            $this->error("{$slug}: {$reason}");
        }

        return $result->failures === [] ? self::SUCCESS : self::FAILURE;
    }
}
