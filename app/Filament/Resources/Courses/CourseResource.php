<?php

namespace App\Filament\Resources\Courses;

use App\Filament\Forms\SlugFields;
use App\Filament\Resources\Courses\Pages\ManageCourses;
use App\Models\Course;
use App\Support\KdgColors;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $modelLabel = 'vak';

    protected static ?string $pluralModelLabel = 'vakken';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('code')->label('Code')->placeholder('2.1')->required()->maxLength(20),
            ...SlugFields::make('name', 'Naam'),
            Select::make('color')->label('Kleur')->options(KdgColors::options())->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->defaultSort('position')
            ->paginated(false)
            ->columns([
                TextColumn::make('code')->label('Code'),
                TextColumn::make('name')->label('Naam'),
                TextColumn::make('color')
                    ->label('Kleur')
                    ->formatStateUsing(fn (string $state): string => KdgColors::options()[$state] ?? $state),
                TextColumn::make('decks_count')->label('Decks')->counts('decks'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->hidden(fn (Course $record): bool => $record->decks()->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCourses::route('/'),
        ];
    }
}
