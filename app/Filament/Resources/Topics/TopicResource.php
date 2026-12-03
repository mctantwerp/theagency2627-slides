<?php

namespace App\Filament\Resources\Topics;

use App\Filament\Forms\SlugFields;
use App\Filament\Resources\Topics\Pages\ManageTopics;
use App\Models\Topic;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TopicResource extends Resource
{
    protected static ?string $model = Topic::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $modelLabel = 'onderwerp';

    protected static ?string $pluralModelLabel = 'onderwerpen';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            ...SlugFields::make('name', 'Naam'),
            Textarea::make('description')->label('Beschrijving')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Naam')->searchable()->sortable(),
                TextColumn::make('decks_count')->label('Decks')->counts('decks'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTopics::route('/'),
        ];
    }
}
