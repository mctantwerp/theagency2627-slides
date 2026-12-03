<?php

namespace App\Jobs;

use App\Actions\ExportDecksToZip;
use App\Models\Deck;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class ExportDecksJob implements ShouldQueue
{
    use Queueable;

    public int $timeout = 3600;

    public int $tries = 1;

    /** @param list<int>|null $deckIds Null exports every deck. */
    public function __construct(
        public int $userId,
        public ?array $deckIds = null,
    ) {}

    public function handle(ExportDecksToZip $export): void
    {
        $decks = Deck::when($this->deckIds !== null, fn ($query) => $query->whereKey($this->deckIds))
            ->orderBy('slug')
            ->get();

        $result = $export->execute($decks);

        $notification = Notification::make()
            ->title('Export klaar')
            ->body("{$result->exported} decks geëxporteerd.")
            ->actions([
                Action::make('download')
                    ->label('Download')
                    ->url(route('exports.show', basename($result->path))),
            ])
            ->success();

        if ($result->failures !== []) {
            $failed = implode(', ', array_keys($result->failures));
            $notification->title('Export klaar, met fouten')->body("{$result->exported} decks geëxporteerd. Mislukt: {$failed}.")->warning();
        }

        $notification->sendToDatabase(User::findOrFail($this->userId));
    }

    public function failed(?Throwable $exception): void
    {
        $user = User::find($this->userId);

        if (! $user) {
            return;
        }

        Notification::make()
            ->title('Export mislukt')
            ->body($exception?->getMessage())
            ->danger()
            ->sendToDatabase($user);
    }
}
