<?php

namespace App\Filament\Resources\Decks\Schemas;

use App\Filament\Forms\SlugFields;
use App\Models\Course;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DeckForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ...SlugFields::make('title', 'Titel'),
                Select::make('course_id')
                    ->label('Vak')
                    ->relationship('course', 'name', fn ($query) => $query->orderBy('position'))
                    ->getOptionLabelFromRecordUsing(fn (Course $record): string => "{$record->code} {$record->name}")
                    ->required(),
                Select::make('topics')
                    ->label('Onderwerpen')
                    ->relationship('topics', 'name')
                    ->multiple()
                    ->preload(),
                TextInput::make('label')
                    ->label('Label boven de titel')
                    ->placeholder('MCT, Zelfstudie')
                    ->maxLength(255),
                Textarea::make('intro')
                    ->label('Korte beschrijving')
                    ->rows(3),
            ]);
    }
}
