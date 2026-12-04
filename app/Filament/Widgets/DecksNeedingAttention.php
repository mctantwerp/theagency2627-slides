<?php

namespace App\Filament\Widgets;

use App\Models\Deck;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DecksNeedingAttention extends DeckTableWidget
{
    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Nog te doen')
            ->description('Concepten en decks zonder slides.')
            ->query(Deck::needingAttention()->with('course')->withCount('slides'))
            ->defaultSort('updated_at', 'desc')
            ->defaultPaginationPageOption(5)
            ->paginationPageOptions([5, 10, 25])
            ->recordUrl($this->editUrl(...))
            ->columns([
                TextColumn::make('title')->label('Titel'),
                TextColumn::make('course.name')->label('Vak'),
                TextColumn::make('reason')
                    ->label('Waarom')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Geen slides' ? 'danger' : 'warning')
                    ->state(fn (Deck $record): string => $record->slides_count ? 'Concept' : 'Geen slides'),
            ])
            ->recordActions([
                $this->viewAction(),
                Action::make('publish')
                    ->label('Publiceren')
                    ->icon(Heroicon::OutlinedEye)
                    ->visible(fn (Deck $record): bool => ! $record->isPublished() && $record->slides_count > 0)
                    ->requiresConfirmation()
                    ->modalDescription('Studenten kunnen dit deck daarna zien.')
                    ->action(fn (Deck $record) => $record->publish()),
            ])
            ->emptyStateHeading('Alles is bij')
            ->emptyStateDescription('Elk deck is gepubliceerd en heeft slides.');
    }
}
