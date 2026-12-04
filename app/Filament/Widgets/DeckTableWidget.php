<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Decks\DeckResource;
use App\Models\Deck;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\TableWidget;

abstract class DeckTableWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    protected function editUrl(Deck $deck): string
    {
        return DeckResource::getUrl('edit', ['record' => $deck]);
    }

    protected function viewAction(): Action
    {
        return Action::make('view')
            ->label('Bekijken')
            ->color('gray')
            ->icon(Heroicon::OutlinedPlay)
            ->url(fn (Deck $record): string => route('decks.show', $record), shouldOpenInNewTab: true);
    }
}
