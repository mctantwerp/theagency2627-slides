<?php

namespace App\Filament\Pages;

use App\Filament\Actions\ImportPdfAction;
use App\Filament\Resources\Decks\DeckResource;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewSite')
                ->label('Site bekijken')
                ->color('gray')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->url(route('home'), shouldOpenInNewTab: true),
            ImportPdfAction::make()->icon(Heroicon::OutlinedArrowUpTray),
            Action::make('createDeck')
                ->label('Nieuw deck')
                ->icon(Heroicon::OutlinedPlus)
                ->url(DeckResource::getUrl('create')),
        ];
    }
}
