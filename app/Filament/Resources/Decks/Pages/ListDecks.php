<?php

namespace App\Filament\Resources\Decks\Pages;

use App\Filament\Actions\ImportPdfAction;
use App\Filament\Actions\QueueDeckExport;
use App\Filament\Resources\Decks\DeckResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDecks extends ListRecords
{
    protected static string $resource = DeckResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportAll')
                ->label('Alles exporteren')
                ->color('gray')
                ->requiresConfirmation()
                ->modalDescription('Van elk deck komen een PDF met notities en een PPTX in één zip. Dat kan enkele minuten duren.')
                ->action(fn () => QueueDeckExport::start()),
            ImportPdfAction::make(),
            CreateAction::make(),
        ];
    }
}
