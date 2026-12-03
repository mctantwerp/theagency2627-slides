<?php

namespace App\Filament\Resources\Decks\Pages;

use App\Filament\Actions\DeckExportActions;
use App\Filament\Resources\Decks\DeckResource;
use App\Models\Deck;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDeck extends EditRecord
{
    protected static string $resource = DeckResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('Bekijken')
                ->color('gray')
                ->url(fn (Deck $record): string => route('decks.show', $record), shouldOpenInNewTab: true),
            Action::make('publish')
                ->label('Publiceren')
                ->hidden(fn (Deck $record): bool => $record->isPublished())
                ->action(fn (Deck $record) => $record->publish()),
            Action::make('unpublish')
                ->label('Depubliceren')
                ->color('warning')
                ->visible(fn (Deck $record): bool => $record->isPublished())
                ->requiresConfirmation()
                ->action(fn (Deck $record) => $record->unpublish()),
            ActionGroup::make([
                Action::make('bumpPatch')->label('Patch (kleine fix)')->action(fn (Deck $record) => $record->bumpPatch()),
                Action::make('bumpMinor')->label('Minor (nieuwe inhoud)')->action(fn (Deck $record) => $record->bumpMinor()),
                Action::make('bumpMajor')->label('Major (grote herwerking)')->action(fn (Deck $record) => $record->bumpMajor()),
            ])
                ->label(fn (): string => 'Versie verhogen')
                ->button()
                ->color('gray'),
            DeckExportActions::group()->button()->color('gray'),
            DeleteAction::make(),
        ];
    }
}
