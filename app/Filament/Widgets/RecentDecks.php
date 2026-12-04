<?php

namespace App\Filament\Widgets;

use App\Models\Deck;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RecentDecks extends DeckTableWidget
{
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Verder werken')
            ->query(Deck::with('course')->withCount('slides')->latest('updated_at')->latest('id')->limit(5))
            ->paginated(false)
            ->recordUrl($this->editUrl(...))
            ->columns([
                TextColumn::make('title')->label('Titel'),
                TextColumn::make('course.name')->label('Vak'),
                TextColumn::make('slides_count')->label('Slides'),
                TextColumn::make('updated_at')->label('Gewijzigd')->since(),
            ])
            ->recordActions([
                $this->viewAction(),
            ])
            ->emptyStateHeading('Nog geen decks')
            ->emptyStateDescription('Maak een nieuw deck of importeer een PDF.');
    }
}
