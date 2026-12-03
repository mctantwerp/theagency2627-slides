<?php

namespace App\Filament\Actions;

use App\Jobs\ExportDecksJob;
use Filament\Notifications\Notification;

class QueueDeckExport
{
    /** @param list<int>|null $deckIds */
    public static function start(?array $deckIds = null): void
    {
        ExportDecksJob::dispatch((int) auth()->id(), $deckIds);

        Notification::make()
            ->title('Export gestart')
            ->body('Je krijgt een melding met de downloadlink als de zip klaar is.')
            ->success()
            ->send();
    }
}
