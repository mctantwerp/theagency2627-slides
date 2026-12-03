<?php

namespace App\Filament\Actions;

use App\Actions\ExportDeckToPdf;
use App\Actions\ExportDeckToPptx;
use App\Models\Deck;
use App\Support\Export\ExportFile;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class DeckExportActions
{
    public static function group(): ActionGroup
    {
        return ActionGroup::make([
            self::action('exportPdf', 'PDF', fn (Deck $deck) => app(ExportDeckToPdf::class)->execute($deck)),
            self::action('exportPdfWithNotes', 'PDF met notities', fn (Deck $deck) => app(ExportDeckToPdf::class)->execute($deck, withNotes: true)),
            self::action('exportPptx', 'PowerPoint (PPTX)', fn (Deck $deck) => app(ExportDeckToPptx::class)->execute($deck)),
        ])->label('Exporteren');
    }

    /** @param Closure(Deck): ExportFile $export */
    private static function action(string $name, string $label, Closure $export): Action
    {
        return Action::make($name)
            ->label($label)
            ->disabled(fn (Deck $record): bool => $record->slides()->doesntExist())
            ->action(function (Deck $record) use ($export): ?StreamedResponse {
                set_time_limit(300);

                try {
                    $file = $export($record);
                } catch (Throwable $exception) {
                    report($exception);
                    Notification::make()->title('Export mislukt')->body($exception->getMessage())->danger()->persistent()->send();

                    return null;
                }

                return response()->streamDownload(function () use ($file): void {
                    echo $file->contents;
                }, $file->name);
            });
    }
}
