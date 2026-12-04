<?php

namespace App\Jobs;

use App\Actions\ImportPdfAsDeck;
use App\Filament\Resources\Decks\DeckResource;
use App\Models\Course;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImportPdfJob implements ShouldQueue
{
    use Queueable;

    public int $timeout = 1800;

    public int $tries = 1;

    public function __construct(
        public int $userId,
        public string $path,
        public string $filename,
        public int $courseId,
    ) {}

    public function handle(ImportPdfAsDeck $import): void
    {
        try {
            $deck = $import->execute(Storage::disk('local')->path($this->path), $this->filename, Course::findOrFail($this->courseId));
        } catch (Throwable $exception) {
            report($exception);
            $this->failed($exception);

            return;
        }

        Storage::disk('local')->delete($this->path);

        Notification::make()
            ->title('Import klaar')
            ->body("\"{$deck->title}\" staat klaar als ongepubliceerd deck.")
            ->actions([
                Action::make('open')->label('Openen')->url(DeckResource::getUrl('edit', ['record' => $deck], panel: 'admin')),
            ])
            ->success()
            ->sendToDatabase(User::findOrFail($this->userId));
    }

    public function failed(?Throwable $exception): void
    {
        Storage::disk('local')->delete($this->path);

        $user = User::find($this->userId);

        if (! $user) {
            return;
        }

        Notification::make()
            ->title('Import mislukt')
            ->body("{$this->filename}: {$exception?->getMessage()}")
            ->danger()
            ->sendToDatabase($user);
    }
}
