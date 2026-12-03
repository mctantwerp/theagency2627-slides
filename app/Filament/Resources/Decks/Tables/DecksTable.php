<?php

namespace App\Filament\Resources\Decks\Tables;

use App\Filament\Actions\DeckExportActions;
use App\Filament\Actions\QueueDeckExport;
use App\Models\Deck;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class DecksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Titel')->searchable()->sortable(),
                TextColumn::make('course.name')->label('Vak')->sortable(),
                TextColumn::make('topics.name')->label('Onderwerpen')->badge(),
                TextColumn::make('slides_count')->label('Slides')->counts('slides'),
                TextColumn::make('version')->label('Versie'),
                IconColumn::make('published')
                    ->label('Gepubliceerd')
                    ->boolean()
                    ->state(fn (Deck $record): bool => $record->isPublished()),
                TextColumn::make('updated_at')->label('Gewijzigd')->date('d/m/Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('course')->label('Vak')->relationship('course', 'name'),
                SelectFilter::make('topics')->label('Onderwerp')->relationship('topics', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
                DeckExportActions::group(),
            ])
            ->toolbarActions([
                BulkAction::make('exportSelection')
                    ->label('Exporteren (zip)')
                    ->deselectRecordsAfterCompletion()
                    ->action(fn (Collection $records) => QueueDeckExport::start($records->modelKeys())),
            ]);
    }
}
